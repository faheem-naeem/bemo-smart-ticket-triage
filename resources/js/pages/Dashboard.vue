
<template>
  <section>
    <div class="dashboard">
      <div class="dashboard__card">
        <h3>Open</h3>
        <div style="font-size:28px; font-weight:700">{{ stats.status.open || 0 }}</div>
      </div>
      <div class="dashboard__card">
        <h3>In Progress</h3>
        <div style="font-size:28px; font-weight:700">{{ stats.status.in_progress || 0 }}</div>
      </div>
      <div class="dashboard__card">
        <h3>Closed</h3>
        <div style="font-size:28px; font-weight:700">{{ stats.status.closed || 0 }}</div>
      </div>
      <div class="dashboard__chart">
        <h3>By Category</h3>
        <canvas id="catChart"></canvas>
      </div>
    </div>
  </section>
</template>

<script>
import axios from 'axios'
import { Chart, ArcElement, Tooltip, Legend, PieController } from 'chart.js'
Chart.register(ArcElement, Tooltip, Legend, PieController)

export default {
  name: 'Dashboard',
  data(){ return { stats: { status:{}, category:{} }, chart: null } },
  methods: {
    async load() { const { data } = await axios.get('/api/stats'); this.stats = data; this.$nextTick(() => this.draw()) },
    draw() {
      if (this.chart) this.chart.destroy()
      const ctx = document.getElementById('catChart')
      const labels = Object.keys(this.stats.category || {})
      const values = Object.values(this.stats.category || {})
      this.chart = new Chart(ctx, { type:'pie', data:{ labels, datasets:[{ data: values }] }, options:{ responsive:true, plugins:{ legend:{ position:'bottom' } } } })
    }
  },
  mounted(){ this.load() }
}
</script>
