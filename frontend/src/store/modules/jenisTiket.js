import { defineStore } from 'pinia'
import { jenisTiketService } from '@/services/jenisTiketService'

export const useJenisTiketStore = defineStore('jenisTiket', {
  state: () => ({
    jenisTiket: [],
    loading: false,
    error: null,
  }),
  
  actions: {
    async fetchJenisTiket() {
      this.loading = true
      try {
        const response = await jenisTiketService.getAll()
        this.jenisTiket = response.data
        return response.data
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