import { createApp } from 'vue'
import App from './dashboard.vue'

const app = createApp(App)

app.config.errorHandler = (err, instance, info) => {
  console.error('Global error:', err)
  console.error('Component:', instance)
  console.error('Error info:', info)
}

app.config.warnHandler = (msg, instance, trace) => {
  console.warn('Vue warning:', msg)
}

app.mount('#dashboard')
