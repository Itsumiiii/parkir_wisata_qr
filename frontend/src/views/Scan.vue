<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <Sidebar />
    
    <div class="md:ml-64">
      <!-- Navbar -->
      <Navbar />
      
      <!-- Main Content -->
      <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
          <h1 class="text-2xl font-semibold text-gray-900 mb-6">Sistem Tiket Keluar</h1>
          
          <!-- Tabs -->
          <div class="mb-6">
            <nav class="flex space-x-4" aria-label="Tabs">
              <button
                @click="activeTab = 'qr'"
                :class="[
                  activeTab === 'qr'
                    ? 'bg-indigo-100 text-indigo-700'
                    : 'text-gray-500 hover:text-gray-700',
                  'px-3 py-2 font-medium text-sm rounded-md'
                ]"
              >
                📷 Scan QR Code
              </button>
              <button
                @click="activeTab = 'manual'"
                :class="[
                  activeTab === 'manual'
                    ? 'bg-indigo-100 text-indigo-700'
                    : 'text-gray-500 hover:text-gray-700',
                  'px-3 py-2 font-medium text-sm rounded-md'
                ]"
              >
                ⌨️ Input Manual
              </button>
            </nav>
          </div>
          
          <!-- QR Scanner Tab -->
          <div v-show="activeTab === 'qr'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
              <QRScanner 
                :result="scanResult"
                @process-exit="processExit"
                @reset-scan="resetScan"
              />
            </div>
            
            <div v-if="scanResult">
              <ScanResult 
                :result="scanResult"
                @close="resetScan"
              />
            </div>
            <div v-else class="bg-white shadow rounded-lg p-6">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Petunjuk Penggunaan</h3>
              <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                  <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">•</span>
                  <span>Arahkan kamera pada QR Code tiket pengunjung</span>
                </li>
                <li class="flex items-start">
                  <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">•</span>
                  <span>Sistem akan otomatis membaca dan memproses tiket</span>
                </li>
                <li class="flex items-start">
                  <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">•</span>
                  <span>Jika status tiket aktif, klik tombol "Proses Keluar"</span>
                </li>
                <li class="flex items-start">
                  <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">•</span>
                  <span>Sistem akan menghitung denda jika ada</span>
                </li>
              </ul>
            </div>
          </div>
          
          <!-- Manual Input Tab -->
          <div v-show="activeTab === 'manual'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Manual Input Form -->
            <div class="bg-white shadow rounded-lg p-6">
              <h3 class="text-lg font-semibold mb-4">Input Kode Tiket Manual</h3>
              <form @submit.prevent="processManualExit" class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Tiket
                  </label>
                  <input
                    v-model="manualCode"
                    type="text"
                    placeholder="Contoh: B202312700001"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    required
                  />
                </div>
                <button
                  type="submit"
                  :disabled="loading || !manualCode"
                  class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg hover:bg-indigo-700 disabled:bg-gray-400 transition-colors"
                >
                  <span v-if="loading">Memproses...</span>
                  <span v-else>Proses Keluar</span>
                </button>
              </form>
              
              <!-- Active Tickets List -->
              <div class="mt-6">
                <h4 class="font-medium text-gray-900 mb-3">Tiket Aktif</h4>
                <div v-if="loadingTickets" class="text-center py-4">
                  <p class="text-gray-500 text-sm">Memuat...</p>
                </div>
                <div v-else-if="activeTickets.length === 0" class="text-center py-4">
                  <p class="text-gray-500 text-sm">Tidak ada tiket aktif</p>
                </div>
                <div v-else class="space-y-2 max-h-96 overflow-y-auto">
                  <div
                    v-for="ticket in activeTickets"
                    :key="ticket.id"
                    class="border rounded-lg p-3 hover:bg-gray-50 cursor-pointer"
                    @click="manualCode = ticket.kode_tiket"
                  >
                    <div class="flex justify-between">
                      <div>
                        <p class="font-semibold text-sm">{{ ticket.kode_tiket }}</p>
                        <p class="text-xs text-gray-500">{{ ticket.jenis_tiket?.nama_jenis }}</p>
                      </div>
                      <div class="text-right">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">Aktif</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Result -->
            <div v-if="manualResult" class="bg-white shadow rounded-lg p-6">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-green-600">✓ Berhasil Diproses</h3>
                <button
                  @click="resetManual"
                  class="text-sm text-indigo-600 hover:text-indigo-700"
                >
                  Reset
                </button>
              </div>
              
              <div class="space-y-3">
                <div class="flex justify-between">
                  <span class="text-gray-600">Kode Tiket:</span>
                  <span class="font-semibold">{{ manualResult.tiket.kode_tiket }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Jenis:</span>
                  <span class="font-semibold">{{ manualResult.tiket.jenis_tiket?.nama_jenis }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Durasi:</span>
                  <span class="font-semibold">{{ manualResult.durasi_parkir }}</span>
                </div>
                <div class="border-t pt-3">
                  <div class="flex justify-between text-lg">
                    <span>Harga:</span>
                    <span class="font-semibold">Rp {{ formatCurrency(manualResult.tiket.harga) }}</span>
                  </div>
                  <div v-if="manualResult.denda > 0" class="flex justify-between text-lg text-red-600">
                    <span>Denda:</span>
                    <span class="font-semibold">Rp {{ formatCurrency(manualResult.denda) }}</span>
                  </div>
                  <div class="flex justify-between text-xl font-bold border-t pt-2 mt-2">
                    <span>Total:</span>
                    <span class="text-green-600">Rp {{ formatCurrency(manualResult.total_bayar) }}</span>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="bg-white shadow rounded-lg p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Info</h3>
              <p class="text-gray-600">Masukkan kode tiket atau pilih dari daftar tiket aktif untuk memproses keluar tanpa scan QR.</p>
            </div>
          </div>
        </div>
      </main>
      
      <!-- Footer -->
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useScanStore } from '@/stores/scan'
import { scanService } from '@/services/scanService'
import { tiketService } from '@/services/tiketService'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'
import QRScanner from '@/components/scan/QRScanner.vue'
import ScanResult from '@/components/scan/ScanResult.vue'

const scanStore = useScanStore()
const { showToast } = useToast()

const activeTab = ref('qr')
const scanResult = ref(null)
const manualCode = ref('')
const manualResult = ref(null)
const loading = ref(false)
const activeTickets = ref([])
const loadingTickets = ref(false)

// Load active tickets when component mounts
onMounted(() => {
  loadActiveTickets()
})

const loadActiveTickets = async () => {
  loadingTickets.value = true
  try {
    const response = await tiketService.getAll({ status: 'aktif', limit: 20 })
    activeTickets.value = response.data.data || []
  } catch (err) {
    console.error('Failed to load tickets:', err)
  } finally {
    loadingTickets.value = false
  }
}

// Process exit for scanned ticket
const processExit = async (kodeTiket) => {
  try {
    const result = await scanStore.scanExit({ kode_tiket: kodeTiket })
    scanResult.value = result
    showToast('Tiket berhasil diproses keluar', 'success')
    await loadActiveTickets() // Reload tickets
  } catch (error) {
    console.error('Scan exit error:', error)
    showToast('Gagal memproses tiket. Silakan coba lagi.', 'error')
  }
}

// Process manual exit
const processManualExit = async () => {
  if (!manualCode.value) return
  
  loading.value = true
  try {
    const response = await scanService.scanExit({ kode_tiket: manualCode.value })
    if (response.data.success) {
      manualResult.value = response.data.data
      showToast('Tiket berhasil diproses!', 'success')
      await loadActiveTickets() // Reload tickets
    } else {
      showToast(response.data.message || 'Gagal memproses tiket', 'error')
    }
  } catch (error) {
    console.error('Manual exit error:', error)
    showToast(error.response?.data?.message || 'Terjadi kesalahan', 'error')
  } finally {
    loading.value = false
  }
}

// Reset scan
const resetScan = () => {
  scanResult.value = null
}

// Reset manual
const resetManual = () => {
  manualCode.value = ''
  manualResult.value = null
}

const formatCurrency = (value) => {
  if (!value) return '0'
  return new Intl.NumberFormat('id-ID').format(value)
}
</script>