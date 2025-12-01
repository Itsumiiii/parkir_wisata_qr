<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <Sidebar />
    
    <div class="md:ml-64">
      <!-- Navbar -->
      <Navbar />
      
      <!-- Main Content -->
      <main class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-8">
          <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Cetak Tiket</h1>
            <button
              @click="printTicket"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
              </svg>
              Cetak Tiket
            </button>
          </div>
          
          <!-- Ticket Preview -->
          <div ref="ticketContent" class="bg-white shadow rounded-lg p-8 mb-6">
            <div class="max-w-2xl mx-auto text-center">
              <!-- Header -->
              <div class="mb-6">
                <h1 class="text-2xl font-bold">SISTEM TIKET PARKIR & WISATA</h1>
                <p class="text-gray-600">QR Code Tiket</p>
              </div>
              
              <!-- Ticket Info -->
              <div class="border rounded-lg p-6 mb-6 text-left">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <p class="text-sm text-gray-600">Kode Tiket</p>
                    <p class="font-semibold text-lg">{{ ticket.kode_tiket || 'N/A' }}</p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Tanggal Masuk</p>
                    <p>{{ formatDate(ticket.tanggal_masuk) || 'N/A' }}</p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Loket</p>
                    <p class="capitalize">{{ ticket.loket === 'A' ? 'Parkir' : 'Wisata' }}</p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Jenis Tiket</p>
                    <p>{{ ticket.jenis_tiket?.nama_jenis || 'N/A' }}</p>
                  </div>
                  <div v-if="ticket.plat_nomor">
                    <p class="text-sm text-gray-600">Plat Nomor</p>
                    <p>{{ ticket.plat_nomor }}</p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Nama Pengunjung</p>
                    <p>{{ ticket.nama_pengunjung || 'N/A' }}</p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Total Bayar</p>
                    <p class="font-semibold">Rp {{ formatCurrency(ticket.total_bayar) || '0' }}</p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <span 
                      class="px-2 py-1 text-xs font-semibold rounded-full"
                      :class="statusClass(ticket.status)"
                    >
                      {{ ticket.status || 'N/A' }}
                    </span>
                  </div>
                </div>
              </div>
              
              <!-- QR Code -->
              <div class="flex justify-center mb-6">
                <div v-if="qrCodeUrl" class="border p-4 bg-white">
                  <img :src="qrCodeUrl" alt="QR Code Tiket" class="w-48 h-48" />
                  <p class="text-center mt-2 text-sm text-gray-600">Scan untuk keluar</p>
                </div>
                <div v-else class="border-2 border-dashed rounded-xl w-48 h-48 flex items-center justify-center">
                  <p class="text-gray-500">QR Code</p>
                </div>
              </div>
              
              <!-- Footer -->
              <div class="text-center text-sm text-gray-500 border-t pt-4">
                <p>Terima kasih atas kunjungan Anda</p>
                <p>{{ new Date().toLocaleString() }}</p>
              </div>
            </div>
          </div>
          
          <!-- Print Preview Section -->
          <div class="bg-gray-100 p-4 rounded-lg">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Pratinjau Cetakan</h3>
            <p class="text-gray-600 mb-4">Tiket akan dicetak dengan format yang optimal sesuai pengaturan printer Anda.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <button
                @click="printTicket"
                class="flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
              >
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                </svg>
                Cetak
              </button>
              
              <button
                @click="goBack"
                class="flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali
              </button>
              
              <button
                @click="downloadPDF"
                class="flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
                Unduh PDF
              </button>
            </div>
          </div>
        </div>
      </main>
      
      <!-- Footer -->
      <Footer />
    </div>
    
    <!-- Print-only section -->
    <div class="hidden print:block bg-white p-8">
      <div class="max-w-2xl mx-auto text-center">
        <!-- Header -->
        <div class="mb-6">
          <h1 class="text-2xl font-bold">SISTEM TIKET PARKIR & WISATA</h1>
          <p class="text-gray-600">QR Code Tiket</p>
        </div>
        
        <!-- Ticket Info -->
        <div class="border rounded-lg p-6 mb-6 text-left">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-sm text-gray-600">Kode Tiket</p>
              <p class="font-semibold text-lg">{{ ticket.kode_tiket || 'N/A' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600">Tanggal Masuk</p>
              <p>{{ formatDate(ticket.tanggal_masuk) || 'N/A' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600">Loket</p>
              <p class="capitalize">{{ ticket.loket === 'A' ? 'Parkir' : 'Wisata' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600">Jenis Tiket</p>
              <p>{{ ticket.jenis_tiket?.nama_jenis || 'N/A' }}</p>
            </div>
            <div v-if="ticket.plat_nomor">
              <p class="text-sm text-gray-600">Plat Nomor</p>
              <p>{{ ticket.plat_nomor }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600">Nama Pengunjung</p>
              <p>{{ ticket.nama_pengunjung || 'N/A' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600">Total Bayar</p>
              <p class="font-semibold">Rp {{ formatCurrency(ticket.total_bayar) || '0' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600">Status</p>
              <span 
                class="px-2 py-1 text-xs font-semibold rounded-full"
                :class="statusClass(ticket.status)"
              >
                {{ ticket.status || 'N/A' }}
              </span>
            </div>
          </div>
        </div>
        
        <!-- QR Code -->
        <div class="flex justify-center mb-6">
          <div v-if="qrCodeUrl" class="border p-4 bg-white">
            <img :src="qrCodeUrl" alt="QR Code Tiket" class="w-48 h-48" />
            <p class="text-center mt-2 text-sm text-gray-600">Scan untuk keluar</p>
          </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center text-sm text-gray-500 border-t pt-4">
          <p>Terima kasih atas kunjungan Anda</p>
          <p>{{ new Date().toLocaleString() }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useTiketStore } from '@/stores/tiket'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'
import html2pdf from 'html2pdf.js'

const route = useRoute()
const router = useRouter()
const tiketStore = useTiketStore()
const { showToast } = useToast()

const ticket = ref({})
const qrCodeUrl = ref('')
const ticketContent = ref(null)

// Get ticket ID from route
const ticketId = route.params.id

// Fetch ticket details
const fetchTicket = async () => {
  try {
    const ticketData = await tiketStore.getTicket(ticketId)
    ticket.value = ticketData
    
    // Get print data which includes QR code URL
    const printData = await tiketStore.getPrintData(ticketId)
    qrCodeUrl.value = printData.qr_code_url
  } catch (error) {
    console.error('Error fetching ticket:', error)
    showToast('Gagal memuat data tiket', 'error')
    router.push('/daftar-tiket')
  }
}

// Print ticket
const printTicket = () => {
  window.print()
}

// Download as PDF
const downloadPDF = () => {
  if (!ticketContent.value) return
  
  const element = ticketContent.value
  const opt = {
    margin: 10,
    filename: `Tiket-${ticket.value.kode_tiket || 'download'}.pdf`,
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'mm', format: 'a5', orientation: 'portrait' }
  }
  
  // Show loading toast
  showToast('Sedang membuat PDF...', 'info')
  
  html2pdf().set(opt).from(element).save().then(() => {
    showToast('PDF berhasil diunduh', 'success')
  }).catch(err => {
    console.error('PDF generation error:', err)
    showToast('Gagal membuat PDF', 'error')
  })
}

// Go back to ticket list
const goBack = () => {
  router.push('/daftar-tiket')
}

// Format date
const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleString('id-ID')
}

// Format currency
const formatCurrency = (value) => {
  if (!value) return '0'
  return value.toLocaleString('id-ID')
}

// Get status class
const statusClass = (status) => {
  switch(status) {
    case 'aktif':
      return 'bg-green-100 text-green-800'
    case 'keluar':
      return 'bg-gray-100 text-gray-800'
    case 'expired':
      return 'bg-red-100 text-red-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

// Initialize
onMounted(() => {
  if (ticketId) {
    fetchTicket()
  } else {
    router.push('/daftar-tiket')
  }
})
</script>