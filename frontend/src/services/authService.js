import api from './api'

export const authService = {
  // Login
  login(credentials) {
    return api.post('/login', credentials)
  },

  // Logout
  logout() {
    return api.post('/logout')
  },

  // Get current user
  getUser() {
    return api.get('/user')
  },

  // Set auth token in axios defaults
  setAuthToken(token) {
    if (token) {
      api.defaults.headers.common['Authorization'] = `Bearer ${token}`
    } else {
      delete api.defaults.headers.common['Authorization']
    }
  },

  // Remove auth token
  removeAuthToken() {
    delete api.defaults.headers.common['Authorization']
  }
}