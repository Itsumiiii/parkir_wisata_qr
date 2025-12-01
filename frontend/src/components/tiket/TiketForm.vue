<template>
  <div class="bg-white shadow sm:rounded-lg">
    <div class="px-4 py-5 sm:p-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Buat Tiket Baru</h3>
      <div class="mt-4 space-y-4">
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
          <!-- Loket Selection -->
          <div class="sm:col-span-2">
            <label for="loket" class="block text-sm font-medium text-gray-700">Loket</label>
            <select
              v-model="formData.loket"
              id="loket"
              @change="onLoketChange"
              class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            >
              <option value="A">Loket A - Parkir</option>
              <option value="B">Loket B - Wisata</option>
            </select>
          </div>

          <!-- Jenis Tiket -->
          <div class="sm:col-span-2">
            <label for="jenis_tiket_id" class="block text-sm font-medium text-gray-700">Jenis Tiket</label>
            <select
              v-model="formData.jenis_tiket_id"
              id="jenis_tiket_id"
              :disabled="!jenisTiketOptions.length"
              class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            >
              <option value="">Pilih Jenis Tiket</option>
              <option 
                v-for="tiket in jenisTiketOptions" 
                :key="tiket.id" 
                :value="tiket.id"
              >
                {{ tiket.nama_jenis }} (Rp {{ formatCurrency(tiket.harga) }})
              </option>
            </select>
          </div>

          <!-- Harga Manual (only for parkir) -->
          <div v-if="showHargaManual" class="sm:col-span-2">
            <label for="harga_manual" class="block text-sm font-medium text-gray-700">Harga Manual (Rp)</label>
            <input
              type="number"
              v-model="formData.harga_manual"
              id="harga_manual"
              class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              placeholder="Kosongkan jika tidak ingin override harga"
            />
          </div>

          <!-- Plat Nomor (only for parkir) -->
          <div v-if="showPlatNomor" class="sm:col-span-3">
            <label for="plat_nomor" class="block text-sm font-medium text-gray-700">Plat Nomor</label>
            <input
              type="text"
              v-model="formData.plat_nomor"
              id="plat_nomor"
              class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              placeholder="Contoh: B1234XYZ"
            />
          </div>

          <!-- Nama Pengunjung -->
          <div class="sm:col-span-3">
            <label for="nama_pengunjung" class="block text-sm font-medium text-gray-700">Nama Pengunjung</label>
            <input
              type="text"
              v-model="formData.nama_pengunjung"
              id="nama_pengunjung"
              class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              placeholder="Nama pengunjung"
            />
          </div>

          <!-- Jumlah Pengunjung -->
          <div class="sm:col-span-2">
            <label for="jumlah_pengunjung" class="block text-sm font-medium text-gray-700">Jumlah Pengunjung</label>
            <input
              type="number"
              v-model="formData.jumlah_pengunjung"
              id="jumlah_pengunjung"
              min="1"
              class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            />
          </div>

          <!-- Warga Lokal Checkbox -->
          <div class="sm:col-span-2 flex items-center mt-4">
            <input
              type="checkbox"
              v-model="formData.is_warga_lokal"
              id="is_warga_lokal"
              class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
            />
            <label for="is_warga_lokal" class="ml-2 block text-sm text-gray-900">Warga Lokal (Gratis)</label>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
          <button
            @click="submitForm"
            :disabled="!isFormValid || submitting"
            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
          >
            {{ submitting ? 'Membuat...' : 'Buat Tiket' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useTiketStore } from '@/stores/tiket'
import { useJenisTiketStore } from '@/stores/jenisTiket'

const tiketStore = useTiketStore()
const jenisTiketStore = useJenisTiketStore()

const formData = ref({
  loket: 'A',
  jenis_tiket_id: '',
  plat_nomor: '',
  nama_pengunjung: '',
  jumlah_pengunjung: 1,
  harga_manual: null,
  is_warga_lokal: false
})

const submitting = ref(false)

// Filter jenis tiket based on selected loket
const jenisTiketOptions = computed(() => {
  if (!jenisTiketStore.jenisTiket.length) return []
  
  return jenisTiketStore.jenisTiket.filter(tiket => 
    tiket.loket === formData.value.loket
  )
})

// Show plat nomor field only for parkir
const showPlatNomor = computed(() => formData.value.loket === 'A')

// Show harga manual field only for parkir
const showHargaManual = computed(() => formData.value.loket === 'A')

// Check if form is valid
const isFormValid = computed(() => {
  return formData.value.loket && 
         formData.value.jenis_tiket_id && 
         formData.value.nama_pengunjung
})

onMounted(async () => {
  await jenisTiketStore.fetchJenisTiket()
})

const onLoketChange = () => {
  // Reset jenis_tiket_id when loket changes
  formData.value.jenis_tiket_id = ''
}

const submitForm = async () => {
  if (!isFormValid.value) return
  
  submitting.value = true
  
  try {
    const tiket = await tiketStore.createTiket({
      ...formData.value,
      // Convert harga_manual to null if empty string
      harga_manual: formData.value.harga_manual || null
    })
    
    // Reset form
    resetForm()
    
    // Emit success event
    emit('success', tiket)
  } catch (error) {
    console.error('Error creating ticket:', error)
    // Emit error event
    emit('error', error)
  } finally {
    submitting.value = false
  }
}

const resetForm = () => {
  formData.value = {
    loket: 'A',
    jenis_tiket_id: '',
    plat_nomor: '',
    nama_pengunjung: '',
    jumlah_pengunjung: 1,
    harga_manual: null,
    is_warga_lokal: false
  }
}

const formatCurrency = (value) => {
  if (!value) return '0'
  return value.toLocaleString('id-ID')
}

// Define emit
const emit = defineEmits(['success', 'error'])
</script>