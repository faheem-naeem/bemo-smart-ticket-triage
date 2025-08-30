
<template>
  <section class="ticket-detail" v-if="ticket">
    <h2>{{ ticket.subject }}</h2>
    <p style="white-space:pre-line">{{ ticket.body }}</p>

    <div class="ticket-detail__meta">
      <label>Status</label>
      <select class="select" v-model="ticket.status" @change="save('status')">
        <option value="open">Open</option>
        <option value="in_progress">In Progress</option>
        <option value="closed">Closed</option>
      </select>

      <label>Category</label>
      <select class="select" v-model="ticket.category" @change="save('category')">
        <option disabled value="">Select…</option>
        <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
      </select>

      <button class="button" :disabled="busy" @click="classify">Run Classification</button>
    </div>

    <div class="form__group">
      <label>Internal Note</label>
      <textarea class="input" v-model="ticket.note" rows="5" @input="liveValidate"></textarea>
      <div class="form__error" v-if="noteError">{{ noteError }}</div>
      <div style="margin-top:8px;">
        <button class="button" :disabled="busy || !!noteError" @click="save('note')">Save Note</button>
      </div>
    </div>

    <div class="form__group">
      <label>AI Explanation</label>
      <div class="input" style="min-height:60px;">{{ ticket.explanation || '—' }}</div>
    </div>
    <div class="form__group">
      <label>Confidence</label>
      <div class="input">{{ ticket.confidence != null ? ticket.confidence.toFixed(2) : '—' }}</div>
    </div>
  </section>
</template>

<script>
import axios from 'axios'
export default {
  name: 'TicketDetail',
  data() {
    return { ticket: null, categories: ['billing','technical','account','general'], busy:false, noteError:'' }
  },
  methods: {
    async load() { const { data } = await axios.get(`/api/tickets/${this.$route.params.id}`); this.ticket = data },
    async save(field) {
      this.busy = true
      try {
        const payload = {}
        if (field === 'status') payload.status = this.ticket.status
        if (field === 'category') payload.category = this.ticket.category
        if (field === 'note') payload.note = this.ticket.note
        const { data } = await axios.patch(`/api/tickets/${this.ticket.id}`, payload)
        this.ticket = data
      } finally { this.busy = false }
    },
    liveValidate() { this.noteError = this.ticket.note && this.ticket.note.length > 2000 ? 'Note too long.' : '' },
    async classify() { this.busy = true; try { await axios.post(`/api/tickets/${this.ticket.id}/classify`) } finally { this.busy=false; this.load() } }
  },
  mounted() { this.load() }
}
</script>
