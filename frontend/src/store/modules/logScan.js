import { defineStore } from 'pinia'

export const useLogScanStore = defineStore('logScan', {
  state: () => ({
    logs: [],
    currentLog: null,
    loading: false,
    error: null,
  }),
  
  actions: {
    async fetchLogs(params = {}) {
      this.loading = true
      try {
        // In a real implementation, this would call the API
        // For now, we'll return mock data
        const mockLogs = [
          {
            id: 1,
            transaksi_id: 1,
            user_id: 1,
            jenis_scan: 'masuk',
            waktu_scan: new Date().toISOString(),
            keterangan: 'Scan masuk tiket'
          }
        ]
        this.logs = mockLogs
        return { data: mockLogs, meta: {} }
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async getLog(id) {
      this.loading = true
      try {
        // In a real implementation, this would call the API
        this.currentLog = { id, name: 'Mock Log' }
        return this.currentLog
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