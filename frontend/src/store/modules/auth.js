import { defineStore } from 'pinia'
import { authService } from '@/services/authService'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    isAuthenticated: false,
  }),

  getters: {
    currentUser: (state) => state.user,
    authToken: (state) => state.token,
  },

  actions: {
    async login(credentials) {
      try {
        const response = await authService.login(credentials)
        const { user, token } = response.data

        this.user = user
        this.token = token
        this.isAuthenticated = true

        // Store token in localStorage
        localStorage.setItem('token', token)

        // Set authorization header for future requests
        authService.setAuthToken(token)

        return response
      } catch (error) {
        this.logout()
        throw error
      }
    },

    async logout() {
      try {
        // Only try to logout from server if we have a token
        if (this.token) {
          await authService.logout()
        }
      } catch (error) {
        // If server logout fails, we still want to clear local state
        console.error('Logout error:', error)
      } finally {
        // Clear local state regardless of server logout result
        this.user = null
        this.token = null
        this.isAuthenticated = false

        // Remove token from localStorage
        localStorage.removeItem('token')

        // Remove authorization header
        authService.removeAuthToken()
      }
    },

    async fetchUser() {
      if (!this.token) {
        console.log('No token found in state/localStorage')
        throw new Error('No token available')
      }

      try {
        console.log('Fetching user with token:', this.token.substring(0, 10) + '...')
        // Set the token for this request
        authService.setAuthToken(this.token)

        const response = await authService.getUser()
        console.log('Fetch user response:', response.status)
        this.user = response.data.user
        this.isAuthenticated = true

        return response
      } catch (error) {
        console.error('Fetch user error:', error.response?.status, error.message)
        // If fetching user fails, clear auth state
        this.logout()
        throw error
      }
    },

    checkAuth() {
      // Check if user is authenticated based on stored token
      if (this.token) {
        this.isAuthenticated = true
        // Optionally fetch user data to validate token
        this.fetchUser().catch(() => {
          // If user fetch fails, token might be invalid, logout
          this.logout()
        })
      }
    }
  }
})