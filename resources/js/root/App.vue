
<template>
  <div :data-theme="theme">
    <header class="app-header">
      <div class="app-header__brand">Smart Ticket Triage</div>
      <nav class="app-header__nav">
        <RouterLink to="/tickets">Tickets</RouterLink>
        <RouterLink to="/dashboard">Dashboard</RouterLink>
      </nav>
      <button class="button button--ghost" @click="toggleTheme">
        {{ theme === 'dark' ? 'Light' : 'Dark' }} Mode
      </button>
    </header>
    <main class="container">
      <RouterView />
    </main>
  </div>
</template>

<script>
export default {
  name: 'RootApp',
  data() { return { theme: localStorage.getItem('theme') || 'light' } },
  methods: {
    toggleTheme() {
      this.theme = this.theme === 'dark' ? 'light' : 'dark'
      localStorage.setItem('theme', this.theme)
      document.documentElement.setAttribute('data-theme', this.theme)
    }
  },
  mounted() { document.documentElement.setAttribute('data-theme', this.theme) }
}
</script>
