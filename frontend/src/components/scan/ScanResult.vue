<template>
  <div v-if="result" class="bg-white shadow rounded-lg p-6">
    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Hasil Scan</h3>
    
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
      <div class="bg-blue-50 p-4 rounded-lg">
        <h4 class="text-md font-medium text-blue-800">Info Tiket</h4>
        <div class="mt-2 space-y-2">
          <div class="flex justify-between">
            <span class="text-gray-600">Kode Tiket:</span>
            <span class="font-medium">{{ result.tiket.kode_tiket }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Loket:</span>
            <span class="font-medium">{{ result.tiket.loket === 'A' ? 'Parkir' : 'Wisata' }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Jenis Tiket:</span>
            <span class="font-medium">{{ result.tiket.jenis_tiket?.nama_jenis }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Nama Pengunjung:</span>
            <span class="font-medium">{{ result.tiket.nama_pengunjung || '-' }}</span>
          </div>
          <div v-if="result.tiket.plat_nomor" class="flex justify-between">
            <span class="text-gray-600">Plat Nomor:</span>
            <span class="font-medium">{{ result.tiket.plat_nomor }}</span>
          </div>
        </div>
      </div>
      
      <div class="bg-green-50 p-4 rounded-lg">
        <h4 class="text-md font-medium text-green-800">Info Pembayaran</h4>
        <div class="mt-2 space-y-2">
          <div class="flex justify-between">
            <span class="text-gray-600">Harga Awal:</span>
            <span class="font-medium">Rp {{ formatCurrency(result.tiket.harga) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Denda:</span>
            <span class="font-medium">Rp {{ formatCurrency(result.denda) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Total Bayar:</span>
            <span class="font-bold text-lg">Rp {{ formatCurrency(result.total_bayar) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Durasi Parkir:</span>
            <span class="font-medium">{{ result.durasi_parkir }}</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mt-6 flex justify-end space-x-3">
      <button
        @click="$emit('close')"
        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
      >
        Tutup
      </button>
    </div>
  </div>
</template>

<script setup>


const props = defineProps({
  result: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['close'])

const formatCurrency = (value) => {
  if (!value) return '0'
  return value.toLocaleString('id-ID')
}
</script>
