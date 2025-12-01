import api from './api'

export const logScanService = {
    getLogs(params) {
        return api.get('/log-scan', { params })
    },

    getLog(id) {
        return api.get(`/log-scan/${id}`)
    }
}
