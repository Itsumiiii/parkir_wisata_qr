<template>
  <div class="hidden print:block bg-white p-8">
    <div class="max-w-2xl mx-auto">
      <!-- Header -->
      <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">SISTEM TIKET PARKIR & WISATA</h1>
        <p class="text-gray-600">QR Code Tiket</p>
      </div>
      
      <!-- Ticket Info -->
      <div class="border rounded-lg p-6 mb-6">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-sm text-gray-600">Kode Tiket</p>
            <p class="font-semibold text-lg">{{ tiket.kode_tiket }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Tanggal Masuk</p>
            <p>{{ formatDate(tiket.tanggal_masuk) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Loket</p>
            <p class="capitalize">{{ tiket.loket === 'A' ? 'Parkir' : 'Wisata' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Jenis Tiket</p>
            <p>{{ tiket.jenis_tiket?.nama_jenis || 'N/A' }}</p>
          </div>
          <div v-if="tiket.plat_nomor">
            <p class="text-sm text-gray-600">Plat Nomor</p>
            <p>{{ tiket.plat_nomor }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Nama Pengunjung</p>
            <p>{{ tiket.nama_pengunjung || 'N/A' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Total Bayar</p>
            <p class="font-semibold">Rp {{ formatCurrency(tiket.total_bayar) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Status</p>
            <span 
              class="px-2 py-1 text-xs font-semibold rounded-full"
              :class="statusClass(tiket.status)"
            >
              {{ tiket.status }}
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
  
  <!-- Print button for screen view -->
  <div class="hidden sm:block fixed bottom-4 right-4">
    <button
      @click="printTicket"
      class="flex items-center px-4 py-2 bg-green-600 text-white rounded-full shadow-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
    >
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
      </svg>
      Cetak Tiket
    </button>
  </div>
</template>

<script setup>

import dayjs from 'dayjs'

const props = defineProps({
  tiket: {
    type: Object,
    required: true
  },
  qrCodeUrl: {
    type: String,
    default: null
  }
})

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return dayjs(dateString).format('HH:mm - DD/MM/YYYY')
}

const formatCurrency = (value) => {
  if (!value) return '0'
  return value.toLocaleString('id-ID')
}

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

const printTicket = () => {
  window.print()
}
</script>

<style>
@media print {
  body {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  
  .print\:block {
    display: block !important;
  }
}
</style>
