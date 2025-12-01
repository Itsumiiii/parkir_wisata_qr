<template>
  <div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Scan QR Code Tiket</h3>
    
    <div v-if="!isScanning" class="text-center">
      <button
        @click="startScanning"
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
      >
        Mulai Scan
      </button>
    </div>
    
    <div v-else class="relative">
      <div class="qr-frame rounded-lg overflow-hidden">
        <QrcodeStream 
          @detect="onDetect" 
          @init="onInit"
          class="w-full h-96 object-cover"
          :camera="camera"
        >
          <div v-if="loading" class="absolute inset-0 flex items-center justify-center bg-gray-200">
            <div class="text-lg text-gray-600">Memuat kamera...</div>
          </div>
        </QrcodeStream>
      </div>
      
      <div class="mt-4 flex justify-between">
        <button
          @click="stopScanning"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          Berhenti Scan
        </button>
        
        <button
          @click="toggleCamera"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          {{ camera === "auto" ? "Ganti ke Kamera Belakang" : "Ganti ke Kamera Depan" }}
        </button>
      </div>
    </div>
    
    <!-- Result display -->
    <div v-if="scanResult" class="mt-6 p-4 bg-gray-50 rounded-lg">
      <h4 class="font-medium text-gray-900">Hasil Scan:</h4>
      <div class="mt-2 grid grid-cols-1 gap-2">
        <div class="flex justify-between">
          <span class="text-gray-600">Kode Tiket:</span>
          <span class="font-medium">{{ scanResult.kode_tiket }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-600">Loket:</span>
          <span class="font-medium">{{ scanResult.loket === 'A' ? 'Parkir' : 'Wisata' }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-600">Status:</span>
          <span 
            class="px-2 py-1 text-xs font-semibold rounded-full"
            :class="statusClass(scanResult.status)"
          >
            {{ scanResult.status }}
          </span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-600">Jenis Tiket:</span>
          <span class="font-medium">{{ scanResult.jenis_tiket?.nama_jenis }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-600">Total Bayar:</span>
          <span class="font-medium">Rp {{ formatCurrency(scanResult.total_bayar) }}</span>
        </div>
      </div>
      
      <div class="mt-4 flex space-x-3">
        <button
          @click="processExit"
          :disabled="scanResult.status !== 'aktif' || processingExit"
          class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
          :class="{'opacity-50 cursor-not-allowed': scanResult.status !== 'aktif' || processingExit}"
        >
          <span v-if="processingExit">Memproses...</span>
          <span v-else>Proses Keluar</span>
        </button>
        <button
          @click="resetScan"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          Scan Lagi
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue"
import { QrcodeStream } from "vue-qrcode-reader"
import { scanService } from "@/services/scanService"

const isScanning = ref(false)
const scanResult = ref(null)
const loading = ref(false)
const processingExit = ref(false)
const camera = ref("auto")

const startScanning = () => {
  isScanning.value = true
}

const stopScanning = () => {
  isScanning.value = false
}

const resetScan = () => {
  scanResult.value = null
  isScanning.value = false
}

const toggleCamera = () => {
  camera.value = camera.value === "auto" ? "rear" : "auto"
}

const onDetect = async (detectedCodes) => {
  // Check if any code was detected
  if (!detectedCodes || detectedCodes.length === 0) return
  
  const decodedString = detectedCodes[0].rawValue
  
  // Stop the camera immediately after decoding
  isScanning.value = false
  
  try {
    const ticketData = JSON.parse(decodedString)
    // Call the API to validate the ticket
    const response = await scanService.validateTicket(ticketData.kode)
    scanResult.value = response.data.data
  } catch (error) {
    console.error("QR decode error:", error)
    alert("Gagal memvalidasi tiket: " + (error.response?.data?.message || error.message || "Kode QR tidak valid"))
  }
}

const onInit = async (promise) => {
  loading.value = true
  try {
    await promise
  } catch (error) {
    loading.value = false
    if (error.name === "NotAllowedError") {
      alert("Izin kamera ditolak. Harap izinkan akses kamera untuk menggunakan fitur ini.")
    } else if (error.name === "NotFoundError") {
      alert("Tidak ada kamera yang ditemukan pada perangkat ini.")
    } else if (error.name === "NotSupportedError") {
      alert("Fitur kamera tidak didukung di browser ini atau akses tidak aman (harus HTTPS atau localhost). Anda mungkin perlu membuka situs lewat IP address jika lewat jaringan lokal).")
    } else if (error.name === "NotReadableError") {
      alert("Kamera sedang digunakan oleh aplikasi lain.")
    } else {
      alert("Terjadi kesalahan saat mengakses kamera: " + error.message)
    }
    isScanning.value = false
  } finally {
    loading.value = false
  }
}

const processExit = async () => {
  processingExit.value = true
  try {
    const response = await scanService.scanExit({ kode_tiket: scanResult.value.kode_tiket })
    alert("Tiket berhasil diproses keluar")
    resetScan()
  } catch (error) {
    console.error("Process exit error:", error)
    alert("Gagal memproses tiket keluar: " + (error.response?.data?.message || error.message || "Terjadi kesalahan"))
  } finally {
    processingExit.value = false
  }
}

const statusClass = (status) => {
  switch(status) {
    case "aktif":
      return "bg-green-100 text-green-800"
    case "keluar":
      return "bg-gray-100 text-gray-800"
    case "expired":
      return "bg-red-100 text-red-800"
    default:
      return "bg-gray-100 text-gray-800"
  }
}

const formatCurrency = (value) => {
  if (!value) return "0"
  return value.toLocaleString("id-ID")
}
</script>