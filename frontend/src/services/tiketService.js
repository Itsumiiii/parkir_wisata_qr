import api from './api'

export const tiketService = {
  // Get all tickets with pagination and filters
  getAll(params = {}) {
    return api.get('/tiket', { params })
  },

  // Get a single ticket by ID
  getById(id) {
    return api.get(`/tiket/${id}`)
  },

  // Create a new ticket
  create(data) {
    return api.post('/tiket', data)
  },

  // Update a ticket
  update(id, data) {
    return api.put(`/tiket/${id}`, data)
  },

  // Delete a ticket
  delete(id) {
    return api.delete(`/tiket/${id}`)
  },

  // Get print data for a ticket
  getPrintData(id) {
    return api.get(`/tiket/${id}/print`)
  }
}