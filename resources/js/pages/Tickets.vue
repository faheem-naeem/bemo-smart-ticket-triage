
<template>
  <section class="ticket-list">
    <div class="ticket-list__toolbar">
      <input v-model="q" class="input" placeholder="Search subject/body..." @input="debouncedFetch" />
      <select v-model="filters.status" class="select" @change="fetchTickets">
        <option value="">All Status</option>
        <option value="open">Open</option>
        <option value="in_progress">In Progress</option>
        <option value="closed">Closed</option>
      </select>
      <select v-model="filters.category" class="select" @change="fetchTickets">
        <option value="">All Categories</option>
        <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
      </select>
      <button class="button" @click="openModal = true">New Ticket</button>
      <span class="ticket-list__badge">Total: {{ pagination.total }}</span>
    </div>

    <table class="ticket-list__table">
      <thead>
        <tr>
          <th>Subject</th>
          <th>Status</th>
          <th>Category</th>
          <th>Confidence</th>
          <th>Note</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="t in tickets" :key="t.id" :class="{'ticket-list__row--active': activeId === t.id}">
          <td><RouterLink :to="`/tickets/${t.id}`">{{ t.subject }}</RouterLink></td>
          <td>{{ t.status }}</td>
          <td>
            <span v-if="t.category">{{ t.category }}</span>
            <span v-else class="ticket-list__badge">—</span>
          </td>
          <td>{{ t.confidence != null ? t.confidence.toFixed(2) : '—' }}</td>
          <td>
            <span v-if="t.note" class="ticket-list__badge" title="Has note">📝</span>
            <span v-else>—</span>
          </td>
          <td>
            <button class="button" :disabled="loadingId===t.id" @click="classify(t.id)">
              <span v-if="loadingId===t.id">Classifying…</span>
              <span v-else>Classify</span>
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div style="display:flex; gap:8px; padding:12px; justify-content:flex-end;">
      <button class="button button--ghost" :disabled="pagination.page<=1" @click="changePage(pagination.page-1)">Prev</button>
      <span>Page {{ pagination.page }} / {{ totalPages }}</span>
      <button class="button button--ghost" :disabled="pagination.page>=totalPages" @click="changePage(pagination.page+1)">Next</button>
    </div>

    <div v-if="openModal" class="modal" @click.self="openModal=false">
      <div class="modal__card">
        <h3>Create Ticket</h3>
        <div class="form__group">
          <label>Subject</label>
          <input class="input" v-model="form.subject" @input="validate('subject')" />
          <div class="form__error" v-if="errors.subject">{{ errors.subject }}</div>
        </div>
        <div class="form__group">
          <label>Body</label>
          <textarea class="input" v-model="form.body" rows="5" @input="validate('body')"></textarea>
          <div class="form__error" v-if="errors.body">{{ errors.body }}</div>
        </div>
        <div style="display:flex; gap:8px; justify-content:flex-end;">
          <button class="button button--ghost" @click="openModal=false">Cancel</button>
          <button class="button" :disabled="!valid" @click="createTicket">Create</button>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import axios from 'axios'
let debounceTimer

export default {
  name: 'TicketsList',
  data() {
    return {
      q: '',
      filters: { status:'', category:'' },
      pagination: { page:1, per_page:10, total:0 },
      tickets: [],
      categories: ['billing','technical','account','general'],
      loadingId: null,
      activeId: null,
      openModal: false,
      form: { subject:'', body:'' },
      errors: {}
    }
  },
  computed: {
    totalPages() { return Math.max(1, Math.ceil(this.pagination.total / this.pagination.per_page)) },
    valid() {
      return !this.errors.subject && !this.errors.body
        && this.form.subject.trim().length>=3 && this.form.body.trim().length>=10
    }
  },
  methods: {
    async fetchTickets() {
      const params = {
        q: this.q || undefined,
        status: this.filters.status || undefined,
        category: this.filters.category || undefined,
        page: this.pagination.page,
        per_page: this.pagination.per_page
      }
      const { data } = await axios.get('/api/tickets', { params })
      this.tickets = data.data
      this.pagination.total = data.meta.total
      this.pagination.page = data.meta.current_page
      this.pagination.per_page = data.meta.per_page
    },
    debouncedFetch() { clearTimeout(debounceTimer); debounceTimer=setTimeout(()=>this.fetchTickets(),300) },
    changePage(p) { this.pagination.page = p; this.fetchTickets() },
    async classify(id) {
      this.loadingId = id
      try {
        await axios.post(`/api/tickets/${id}/classify`)
        this.activeId = id
        setTimeout(() => this.fetchTickets(), 700)
      } finally {
        this.loadingId = null
      }
    },
    validate(field) {
      if (field === 'subject') {
        this.errors.subject = this.form.subject.trim().length < 3 ? 'Subject must be at least 3 characters.' : ''
      }
      if (field === 'body') {
        this.errors.body = this.form.body.trim().length < 10 ? 'Body must be at least 10 characters.' : ''
      }
    },
    async createTicket() {
      if (!this.valid) return
      await axios.post('/api/tickets', this.form)
      this.openModal = false
      this.form = { subject:'', body:'' }
      this.fetchTickets()
    }
  },
  mounted() { this.fetchTickets() }
}
</script>
