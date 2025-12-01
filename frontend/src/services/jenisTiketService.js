import api from './api'

export const jenisTiketService = {
  // Get all jenis tiket
  getAll() {
    return api.get('/jenis-tiket')
  },

  // Get a specific jenis tiket by ID
  getById(id) {
    return api.get(`/jenis-tiket/${id}`)
  }
}