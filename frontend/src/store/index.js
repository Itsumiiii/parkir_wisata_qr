import { defineStore } from 'pinia'
import { useAuthStore } from './modules/auth'
import { useTiketStore } from './modules/tiket'
import { useLaporanStore } from './modules/laporan'

export const useMainStore = defineStore('main', {
  state: () => ({
    isLoading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => {
      const authStore = useAuthStore()
      return authStore.isAuthenticated
    },

    currentUser: (state) => {
      const authStore = useAuthStore()
      return authStore.user
    }
  },

  actions: {
    setLoading(loading) {
      this.isLoading = loading
    },

    setError(error) {
      this.error = error
    },

    clearError() {
      this.error = null
    }
  }
})