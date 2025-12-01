import api from './api'

export const laporanService = {
  // Get financial report
  pendapatan(params) {
    return api.get('/laporan/pendapatan', { params })
  },

  // Get chart data
  chartData(params) {
    return api.get('/laporan/chart-data', { params })
  },

  // Export report
  export(params, format = 'excel') {
    return api({
      url: '/laporan/export', 
      method: 'GET',
      params: { ...params, format },
      responseType: 'blob' // Important: this tells axios to treat the response as binary data
    })
  }
}