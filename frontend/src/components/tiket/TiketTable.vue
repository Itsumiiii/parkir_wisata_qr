<template>
  <div class="bg-white shadow overflow-hidden sm:rounded-md">
    <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Daftar Tiket</h3>
    </div>
    <ul role="list" class="divide-y divide-gray-200">
      <li v-for="ticket in tickets" :key="ticket.id">
        <div class="px-4 py-4 sm:px-6">
          <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-indigo-600 truncate">
              {{ ticket.kode_tiket }}
            </p>
            <div class="ml-2 flex-shrink-0 flex">
              <span 
                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                :class="statusClass(ticket.status)"
              >
                {{ ticket.status }}
              </span>
            </div>
          </div>
          <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-2">
            <div class="flex items-center text-sm text-gray-500">
              <span class="capitalize">{{ ticket.loket === 'A' ? 'Parkir' : 'Wisata' }}</span>
              <span class="mx-2">•</span>
              <span>{{ ticket.jenis_tiket?.nama_jenis || 'N/A' }}</span>
            </div>
            <div class="flex items-center text-sm text-gray-500">
              <span>Nama: {{ ticket.nama_pengunjung || '-' }}</span>
              <span class="mx-2">•</span>
              <span>Plat: {{ ticket.plat_nomor || '-' }}</span>
            </div>
            <div class="flex items-center text-sm text-gray-500">
              <span>Rp {{ formatCurrency(ticket.total_bayar) }}</span>
              <span class="mx-2">•</span>
              <span>{{ formatDate(ticket.tanggal_masuk) }}</span>
            </div>
          </div>
          <div class="mt-3 flex space-x-3">
            <button
              @click="$emit('view', ticket)"
              class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Lihat
            </button>
            <button
              @click="$emit('print', ticket)"
              class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Cetak
            </button>
          </div>
        </div>
      </li>
    </ul>
    
    <!-- Pagination -->
    <div v-if="pagination" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
      <div class="flex-1 flex justify-between sm:hidden">
        <button
          @click="changePage(pagination.current_page - 1)"
          :disabled="!pagination.prev_page_url"
          class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          :class="{'opacity-50 cursor-not-allowed': !pagination.prev_page_url}"
        >
          Sebelumnya
        </button>
        <button
          @click="changePage(pagination.current_page + 1)"
          :disabled="!pagination.next_page_url"
          class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          :class="{'opacity-50 cursor-not-allowed': !pagination.next_page_url}"
        >
          Berikutnya
        </button>
      </div>
      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Menampilkan <span class="font-medium">{{ pagination.from }}</span> 
            sampai <span class="font-medium">{{ pagination.to }}</span> 
            dari <span class="font-medium">{{ pagination.total }}</span> hasil
          </p>
        </div>
        <div>
          <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
            <button
              @click="changePage(pagination.current_page - 1)"
              :disabled="!pagination.prev_page_url"
              class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              :class="{'opacity-50 cursor-not-allowed': !pagination.prev_page_url}"
            >
              <span class="sr-only">Previous</span>
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
              </svg>
            </button>
            
            <span
              v-for="page in getVisiblePages()"
              :key="page"
              @click="changePage(page)"
              :class="[
                'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                page === pagination.current_page
                  ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600'
                  : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
              ]"
              class="cursor-pointer"
            >
              {{ page }}
            </span>
            
            <button
              @click="changePage(pagination.current_page + 1)"
              :disabled="!pagination.next_page_url"
              class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              :class="{'opacity-50 cursor-not-allowed': !pagination.next_page_url}"
            >
              <span class="sr-only">Next</span>
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
              </svg>
            </button>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>

import dayjs from 'dayjs'

const props = defineProps({
  tickets: {
    type: Array,
    default: () => []
  },
  pagination: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['view', 'print', 'changePage'])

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

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return dayjs(dateString).format('HH:mm - DD/MM/YYYY')
}

const formatCurrency = (value) => {
  if (!value) return '0'
  return value.toLocaleString('id-ID')
}

const changePage = (page) => {
  if (page >= 1 && page <= props.pagination.last_page) {
    emit('changePage', page)
  }
}

const getVisiblePages = () => {
  if (!props.pagination) return []
  
  const pages = []
  const currentPage = props.pagination.current_page
  const lastPage = props.pagination.last_page
  
  // Always show first page
  pages.push(1)
  
  // Calculate start and end pages
  let startPage = Math.max(2, currentPage - 1)
  let endPage = Math.min(lastPage - 1, currentPage + 1)
  
  // Add ellipsis if needed
  if (startPage > 2) {
    pages.push('...')
  }
  
  for (let i = startPage; i <= endPage; i++) {
    pages.push(i)
  }
  
  // Add ellipsis if needed
  if (endPage < lastPage - 1) {
    pages.push('...')
  }
  
  // Always show last page if it's not first
  if (lastPage > 1) {
    pages.push(lastPage)
  }
  
  return pages
}
</script>
