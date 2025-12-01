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
          <h1 class="text-2xl font-semibold text-gray-900 mb-6">Log Scan</h1>
          
          <!-- Filters -->
          <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2 lg:grid-cols-4">
              <div>
                <label for="kode_tiket" class="block text-sm font-medium text-gray-700">Kode Tiket</label>
                <input
                  type="text"
                  id="kode_tiket"
                  v-model="filters.kode_tiket"
                  class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  placeholder="Cari kode tiket..."
                />
              </div>
              
              <div>
                <label for="jenis_scan" class="block text-sm font-medium text-gray-700">Jenis Scan</label>
                <select
                  id="jenis_scan"
                  v-model="filters.jenis_scan"
                  class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
                  <option value="">Semua Jenis</option>
                  <option value="masuk">Masuk</option>
                  <option value="keluar">Keluar</option>
                </select>
              </div>
              
              <div>
                <label for="from" class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                <input
                  type="date"
                  id="from"
                  v-model="filters.from"
                  class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                />
              </div>
              
              <div class="flex items-end">
                <button
                  @click="fetchLogs"
                  :disabled="loading"
                  class="w-full inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                >
                  <span v-if="loading">Memuat...</span>
                  <span v-else>Terapkan Filter</span>
                </button>
              </div>
            </div>
          </div>
          
          <!-- Log Table -->
          <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul role="list" class="divide-y divide-gray-200">
              <li v-for="log in logs" :key="log.id">
                <div class="px-4 py-4 sm:px-6">
                  <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-indigo-600 truncate">
                      {{ log.transaksi?.kode_tiket || 'N/A' }}
                    </p>
                    <div class="ml-2 flex-shrink-0 flex">
                      <span 
                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                        :class="jenisScanClass(log.jenis_scan)"
                      >
                        {{ log.jenis_scan === 'masuk' ? 'Masuk' : 'Keluar' }}
                      </span>
                    </div>
                  </div>
                  <div class="mt-2 sm:flex sm:justify-between">
                    <div class="sm:flex">
                      <div class="mr-6 flex items-center text-sm text-gray-500">
                        <span>Petugas: {{ log.user?.nama_lengkap || 'N/A' }}</span>
                      </div>
                      <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                        <span>{{ log.jenis_scan === 'masuk' ? 'Scan Masuk' : 'Scan Keluar' }}</span>
                      </div>
                    </div>
                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                      <span>{{ formatDate(log.waktu_scan) }}</span>
                    </div>
                  </div>
                  <div v-if="log.keterangan" class="mt-2 text-sm text-gray-500">
                    <span>Catatan: {{ log.keterangan }}</span>
                  </div>
                </div>
              </li>
            </ul>
            
            <!-- Pagination -->
            <div v-if="pagination && pagination.total > 0" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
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
                <div class="flex items-center gap-4">
                  <p class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ pagination.from }}</span> 
                    sampai <span class="font-medium">{{ pagination.to }}</span> 
                    dari <span class="font-medium">{{ pagination.total }}</span> hasil
                  </p>
                  
                  <div class="flex items-center">
                    <label for="per_page" class="mr-2 text-sm text-gray-700">Tampilkan:</label>
                    <select
                      id="per_page"
                      v-model="perPage"
                      class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                    >
                      <option :value="10">10</option>
                      <option :value="25">25</option>
                      <option :value="50">50</option>
                      <option :value="100">100</option>
                    </select>
                  </div>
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
        </div>
      </main>
      
      <!-- Footer -->
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { logScanService } from '@/services/logScanService'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'

const { showToast } = useToast()

const logs = ref([])
const pagination = ref(null)
const filters = ref({
  kode_tiket: '',
  jenis_scan: '',
  from: '',
  to: ''
})
const perPage = ref(10)
const loading = ref(false)
const currentPage = ref(1)

// Fetch logs with filters
const fetchLogs = async (page = 1) => {
  loading.value = true
  try {
    const params = {
      page,
      per_page: perPage.value,
      ...filters.value
    }
    
    // Remove empty filters
    Object.keys(params).forEach(key => {
      if (params[key] === '' || params[key] === null) {
        delete params[key]
      }
    })
    
    const response = await logScanService.getLogs(params)
    logs.value = response.data.data
    pagination.value = response.data
    currentPage.value = response.data.current_page
  } catch (error) {
    console.error('Error fetching logs:', error)
    showToast('Gagal memuat log scan', 'error')
  } finally {
    loading.value = false
  }
}

// Watch perPage change
watch(perPage, () => {
  fetchLogs(1)
})

// Change page
const changePage = (page) => {
  if (page >= 1 && page <= (pagination.value?.last_page || 1)) {
    fetchLogs(page)
  }
}

// Get visible pages for pagination
const getVisiblePages = () => {
  if (!pagination.value) return []
  
  const pages = []
  const currentPageNum = pagination.value.current_page
  const lastPage = pagination.value.last_page
  
  // Always show first page
  pages.push(1)
  
  // Calculate start and end pages
  let startPage = Math.max(2, currentPageNum - 1)
  let endPage = Math.min(lastPage - 1, currentPageNum + 1)
  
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

// Format date
const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleString('id-ID')
}

// Get class for jenis scan
const jenisScanClass = (jenis) => {
  return jenis === 'masuk' 
    ? 'bg-green-100 text-green-800' 
    : 'bg-blue-100 text-blue-800'
}

// Initialize component
onMounted(() => {
  // Set default date range to current month
  const date = new Date()
  const firstDay = new Date(date.getFullYear(), date.getMonth(), 1)
  filters.value.from = firstDay.toISOString().split('T')[0]
  
  fetchLogs()
})
</script>