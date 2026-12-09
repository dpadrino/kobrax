import { defineStore } from 'pinia'
import { fetchApiHealth } from '@/services/api'

export const useAppStore = defineStore('app', {
  state: () => ({
    tenantName: 'Gremio Piloto (Demo)',
    bcvRate: '0.00',
    apiStatus: 'checking' as 'checking' | 'ok' | 'error',
    apiVersion: 'v1',
  }),
  actions: {
    async checkHealth() {
      this.apiStatus = 'checking'
      try {
        const res = await fetchApiHealth()
        this.apiStatus = res.data.status === 'ok' ? 'ok' : 'error'
        this.apiVersion = res.data.api_version
      } catch {
        this.apiStatus = 'error'
      }
    },
  },
})
