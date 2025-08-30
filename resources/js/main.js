
import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import App from './root/App.vue'
import Tickets from './pages/Tickets.vue'
import TicketDetail from './pages/TicketDetail.vue'
import Dashboard from './pages/Dashboard.vue'

const routes = [
  { path: '/', redirect: '/tickets' },
  { path: '/tickets', component: Tickets },
  { path: '/tickets/:id', component: TicketDetail, props: true },
  { path: '/dashboard', component: Dashboard },
]

const router = createRouter({ history: createWebHistory(), routes })

const app = createApp(App)
app.use(router)
app.mount('#app')
