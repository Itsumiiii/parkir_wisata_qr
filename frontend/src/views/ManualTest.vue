<template>
  <div class="min-h-screen bg-gray-100 py-8 px-4">
    <div class="max-w-2xl mx-auto">
      <!-- Header -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 mb-2">Manual Test - Keluar & Pembayaran</h1>
        <p class="text-gray-600">Tes proses keluar dan pembayaran tanpa perlu scan QR Code</p>
      </div>

      <!-- Input Form -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form @submit.prevent="processExit" class="space-y-4">
          <div>
            <label for="kode_tiket" class="block text-sm font-medium text-gray-700 mb-2">
              Kode Tiket
            </label>
            <input
              id="kode_tiket"
              v-model="kodeTiket"
              type="text"
              placeholder="Masukkan kode tiket (contoh: TKT-20231128-0001)"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              required
            />
            <p class="mt-1 text-sm text-gray-500">
              Atau cari dari daftar tiket aktif di bawah
            </p>
          </div>

          <button
            type="submit"
            :disabled="loading || !kodeTiket"
            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors"
          >
            <span v-if="loading">Memproses...</span>
            <span v-else>Proses Keluar & Hitung Pembayaran</span>
          </button>
        </form>
      </div>

      <!-- Result Section -->
      <div v-if="result" class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold text-green-600">✓ Berhasil Diproses</h2>
          <button
            @click="resetForm"
            class="text-sm text-blue-600 hover:text-blue-700"
          >
            Tes Lagi
          </button>
        </div>

        <div class="space-y-3 border-t pt-4">
          <div class="flex justify-between">
            <span class="text-gray-600">Kode Tiket:</span>
            <span class="font-semibold">{{ result.tiket.kode_tiket }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Jenis Tiket:</span>
            <span class="font-semibold">{{ result.tiket.jenis_tiket?.nama_jenis }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Plat Nomor:</span>
            <span class="font-semibold">{{ result.tiket.plat_nomor || '-' }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Waktu Masuk:</span>
            <span class="font-semibold">{{ formatDate(result.tiket.tanggal_masuk) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Waktu Keluar:</span>
            <span class="font-semibold">{{ formatDate(result.tiket.tanggal_keluar) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Durasi:</span>
            <span class="font-semibold">{{ result.durasi_parkir }}</span>
          </div>
          
          <div class="border-t pt-3 mt-3">
            <div class="flex justify-between text-lg">
              <span class="text-gray-600">Harga Tiket:</span>
              <span class="font-semibold">Rp {{ formatCurrency(result.tiket.harga) }}</span>
            </div>
            <div class="flex justify-between text-lg" v-if="result.denda > 0">
              <span class="text-red-600">Denda:</span>
              <span class="font-semibold text-red-600">Rp {{ formatCurrency(result.denda) }}</span>
            </div>
            <div class="flex justify-between text-xl font-bold border-t pt-3 mt-3">
              <span>Total Bayar:</span>
              <span class="text-green-600">Rp {{ formatCurrency(result.total_bayar) }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <p class="text-red-800">
          <strong>Error:</strong> {{ error }}
        </p>
        <button
          @click="error = null"
          class="mt-2 text-sm text-red-600 hover:text-red-700 underline"
        >
          Tutup
        </button>
      </div>

      <!-- Active Tickets List -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Tiket Aktif (Belum Keluar)</h2>
        
        <div v-if="loadingTickets" class="text-center py-8">
          <p class="text-gray-500">Memuat tiket...</p>
        </div>

        <div v-else-if="activeTickets.length === 0" class="text-center py-8">
          <p class="text-gray-500">Tidak ada tiket aktif</p>
        </div>

        <div v-else class="space-y-2">
          <div
            v-for="ticket in activeTickets"
            :key="ticket.id"
            class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition-colors"
            @click="selectTicket(ticket.kode_tiket)"
          >
            <div class="flex justify-between items-start">
              <div>
                <p class="font-semibold text-gray-900">{{ ticket.kode_tiket }}</p>
                <p class="text-sm text-gray-600">{{ ticket.jenis_tiket?.nama_jenis }}</p>
                <p class="text-xs text-gray-500 mt-1">
                  Masuk: {{ formatDate(ticket.tanggal_masuk) }}
                </p>
              </div>
              <div class="text-right">
                <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs rounded">
                  Aktif
                </span>
                <p class="text-sm font-semibold mt-1">Rp {{ formatCurrency(ticket.harga) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { scanService } from '@/services/scanService'
import { tiketService } from '@/services/tiketService'
import { useToast } from '@/composables/useNotification'

const { showToast } = useToast()

const kodeTiket = ref('')
const loading = ref(false)
const result = ref(null)
const error = ref(null)
const activeTickets = ref([])
const loadingTickets = ref(false)

// Load active tickets on mount
onMounted(() => {
  loadActiveTickets()
})

const loadActiveTickets = async () => {
  loadingTickets.value = true
  try {
    const response = await tiketService.getAll({ status: 'aktif', limit: 10 })
    activeTickets.value = response.data.data || []
  } catch (err) {
    console.error('Failed to load active tickets:', err)
  } finally {
    loadingTickets.value = false
  }
}

const selectTicket = (kode) => {
  kodeTiket.value = kode
  // Scroll to top
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const processExit = async () => {
  if (!kodeTiket.value) return

  loading.value = true
  error.value = null
  result.value = null

  try {
    const response = await scanService.scanExit({ kode_tiket: kodeTiket.value })
    
    if (response.data.success) {
      result.value = response.data.data
      showToast('Tiket berhasil diproses!', 'success')
      
      // Reload active tickets
      await loadActiveTickets()
    } else {
      error.value = response.data.message || 'Gagal memproses tiket'
      showToast(error.value, 'error')
    }
  } catch (err) {
    console.error('Process exit error:', err)
    error.value = err.response?.data?.message || err.message || 'Terjadi kesalahan saat memproses tiket'
    showToast(error.value, 'error')
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  kodeTiket.value = ''
  result.value = null
  error.value = null
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleString('id-ID', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatCurrency = (amount) => {
  if (!amount) return '0'
  return new Intl.NumberFormat('id-ID').format(amount)
}
</script>
