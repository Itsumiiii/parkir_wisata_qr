<template>
  <div class="bg-white p-4 rounded-lg shadow mb-4">
    <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2 lg:grid-cols-4">
      <!-- Loket Filter -->
      <div>
        <label for="loket" class="block text-sm font-medium text-gray-700">Loket</label>
        <select
          id="loket"
          v-model="filters.loket"
          class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        >
          <option value="">Semua Loket</option>
          <option value="A">Loket A - Parkir</option>
          <option value="B">Loket B - Wisata</option>
        </select>
      </div>
      
      <!-- Status Filter -->
      <div>
        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
        <select
          id="status"
          v-model="filters.status"
          class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        >
          <option value="">Semua Status</option>
          <option value="aktif">Aktif</option>
          <option value="keluar">Keluar</option>
          <option value="expired">Expired</option>
        </select>
      </div>
      
      <!-- Date Range -->
      <div>
        <label for="from" class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
        <input
          type="date"
          id="from"
          v-model="filters.from"
          class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        />
      </div>
      
      <div>
        <label for="to" class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
        <input
          type="date"
          id="to"
          v-model="filters.to"
          class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        />
      </div>
    </div>
    
    <!-- Search and Actions -->
    <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
      <div class="w-full sm:w-1/3">
        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
        <div class="relative rounded-md shadow-sm">
          <input
            type="text"
            id="search"
            v-model="filters.search"
            placeholder="Cari kode tiket, nama, atau plat nomor..."
            class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pr-10 sm:text-sm border-gray-300 rounded-md"
          />
          <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
            </svg>
          </div>
        </div>
      </div>
      
      <div class="flex space-x-3">
        <button
          @click="$emit('apply-filters', filters)"
          class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          Terapkan Filter
        </button>
        
        <button
          @click="resetFilters"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          Reset
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'

// Define emit (defineEmits is a compiler macro and doesn't need to be imported)
const emit = defineEmits(['apply-filters'])

// Initialize filters
const filters = reactive({
  loket: '',
  status: '',
  from: '',
  to: '',
  search: ''
})

// Reset filters function
const resetFilters = () => {
  filters.loket = ''
  filters.status = ''
  filters.from = ''
  filters.to = ''
  filters.search = ''
  
  // Emit updated filters
  emit('apply-filters', { ...filters })
}
</script>