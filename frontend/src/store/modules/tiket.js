import { defineStore } from 'pinia'
import { tiketService } from '@/services/tiketService'

export const useTiketStore = defineStore('tiket', {
  state: () => ({
    tickets: [],
    currentTicket: null,
    loading: false,
    error: null,
  }),
  
  actions: {
    async fetchTickets(params = {}) {
      this.loading = true
      try {
        const response = await tiketService.getAll(params)
        this.tickets = response.data.data
        return response.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async createTiket(data) {
      this.loading = true
      try {
        const response = await tiketService.create(data)
        // Add the new ticket to the local list
        this.tickets.unshift(response.data.data)
        this.currentTicket = response.data.data
        return response.data.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async getTicket(id) {
      this.loading = true
      try {
        const response = await tiketService.getById(id)
        this.currentTicket = response.data
        return response.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async updateTicket(id, data) {
      this.loading = true
      try {
        const response = await tiketService.update(id, data)
        // Update the ticket in the local list
        const index = this.tickets.findIndex(ticket => ticket.id === id)
        if (index !== -1) {
          this.tickets[index] = response.data.data
        }
        this.currentTicket = response.data.data
        return response.data.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async deleteTicket(id) {
      this.loading = true
      try {
        await tiketService.delete(id)
        // Remove the ticket from the local list
        this.tickets = this.tickets.filter(ticket => ticket.id !== id)
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },
    
    async getPrintData(id) {
      try {
        const response = await tiketService.getPrintData(id)
        return response.data
      } catch (error) {
        this.error = error.message
        throw error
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