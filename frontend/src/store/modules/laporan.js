import { defineStore } from "pinia"
import { laporanService } from "@/services/laporanService"

export const useLaporanStore = defineStore("laporan", {
  state: () => ({
    pendapatan: null,
    chartData: null,
    loading: false,
    error: null,
  }),

  actions: {
    async fetchPendapatan(params) {
      this.loading = true
      try {
        const response = await laporanService.pendapatan(params)
        this.pendapatan = response.data
        return response.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchChartData(params) {
      this.loading = true
      try {
        const response = await laporanService.chartData(params)
        this.chartData = response.data
        return response.data
      } catch (error) {
        this.error = error.message
        throw error
      } finally {
        this.loading = false
      }
    },

    async exportLaporan(params, format = "excel") {
      try {
        const response = await laporanService.export(params, format)

        // Create a blob from the response data
        const blob = new Blob([response.data], { type: response.headers["content-type"] })

        // Create a download link
        const url = window.URL.createObjectURL(blob)
        const link = document.createElement("a")
        link.href = url
        link.setAttribute("download", `laporan_${params.from}_to_${params.to}.${format === "csv" ? "csv" : "xlsx"}`)

        // Trigger the download
        document.body.appendChild(link)
        link.click()

        // Clean up
        link.remove()
        window.URL.revokeObjectURL(url)

        return response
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