import api from './api'

export const dashboardService = {
    getStats() {
        return api.get('/dashboard/stats')
    },

    getRecentTickets() {
        return api.get('/dashboard/recent-tickets')
    },

    getAdminStats() {
        return api.get('/dashboard/admin-stats')
    }
}
