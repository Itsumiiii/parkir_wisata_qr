import { defineStore } from 'pinia'
import { scanService } from '@/services/scanService'

export const useScanStore = defineStore('scan', {
  state: () => ({
    scanResult: null,
    loading: false,
    error: null,
  }),
  
  actions: {
    async scanExit(data) {
      this.loading = true
      try {
        const response = await scanService.scanKeluar(data)
        this.scanResult = response.data.data
        return response.data.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async validateTicket(kode) {
      this.loading = true
      try {
        const response = await scanService.validateTiket(kode)
        return response.data.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    setLoading(loading) {
      this.loading = loading
    },
    
    setError(error) {
      this.error = error
    }
  }
})