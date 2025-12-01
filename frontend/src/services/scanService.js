import api from "./api"

export const scanService = {
  // Scan ticket for exit
  scanExit(data) {
    return api.post("/scan/keluar", data)
  },

  // Validate ticket code
  validateTicket(kode) {
    return api.get(`/scan/validate/${kode}`)
  }
}