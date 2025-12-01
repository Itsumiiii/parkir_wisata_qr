<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <Sidebar ref="sidebarRef" />
    
    <div class="md:ml-64">
      <!-- Navbar -->
      <Navbar @toggle-sidebar="toggleSidebar" />
      
      <!-- Main Content -->
      <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
          <h1 class="text-2xl font-semibold text-gray-900 mb-6">Laporan Keuangan</h1>
          
          <!-- Report Filters - Responsive layout -->
          <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2 lg:grid-cols-4">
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
              
              <div class="flex items-end">
                <button
                  @click="fetchReportData"
                  :disabled="loading"
                  class="w-full inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                >
                  <span v-if="loading">Memuat...</span>
                  <span v-else>Tampilkan Laporan</span>
                </button>
              </div>
            </div>
          </div>
          
          <!-- Summary Cards - Stack on mobile -->
          <div v-if="reportData.summary" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                  <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">
                        Total Pendapatan
                      </dt>
                      <dd class="flex items-baseline">
                        <div class="text-2xl font-semibold text-gray-900">
                          Rp {{ formatCurrency(reportData.summary.total_pendapatan) }}
                        </div>
                      </dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                  <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">
                        Total Tiket
                      </dt>
                      <dd class="flex items-baseline">
                        <div class="text-2xl font-semibold text-gray-900">
                          {{ reportData.summary.total_tiket }}
                        </div>
                      </dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                  <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">
                        Tiket Warga Lokal
                      </dt>
                      <dd class="flex items-baseline">
                        <div class="text-2xl font-semibold text-gray-900">
                          {{ reportData.summary.tiket_warga_lokal }}
                        </div>
                      </dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                  <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">
                        Ekspor Laporan
                      </dt>
                      <dd class="flex items-baseline">
                        <button
                          @click="exportReport('excel')"
                          class="text-indigo-600 hover:text-indigo-900"
                        >
                          Ekspor Excel
                        </button>
                      </dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Chart - Full width on mobile -->
          <div class="mb-8">
            <RevenueChart 
              :chart-data="chartData"
              @timeRangeChange="handleTimeRangeChange"
            />
          </div>
          
          <!-- Report Table - Scrollable on mobile -->
          <div class="overflow-x-auto mb-8">
            <ReportTable 
              :report-data="reportData.detail || []"
              :total-records="reportData.summary?.total_tiket || 0"
              @export="exportReport"
            />
          </div>
        </div>
      </main>
      
      <!-- Footer -->
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue'
import { useLaporanStore } from '@/stores/laporan'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'
import RevenueChart from '@/components/laporan/RevenueChart.vue'
import ReportTable from '@/components/laporan/ReportTable.vue'

const laporanStore = useLaporanStore()
const { showToast } = useToast()

// Reference to sidebar for mobile toggle
const sidebarRef = ref(null)

const filters = ref({
  from: new Date().toISOString().split('T')[0], // Today's date
  to: new Date().toISOString().split('T')[0],   // Today's date
  loket: ''
})

const loading = ref(false)
const reportData = ref({
  summary: {},
  detail: []
})
const chartData = ref({})

// Fetch report data
const fetchReportData = async () => {
  if (!filters.value.from || !filters.value.to) {
    showToast('Silakan pilih tanggal awal dan akhir', 'error')
    return
  }
  
  loading.value = true
  try {
    // Fetch summary report
    const reportParams = {
      from: filters.value.from,
      to: filters.value.to,
      loket: filters.value.loket || undefined
    }
    
    reportData.value = await laporanStore.fetchPendapatan(reportParams)
    
    // Fetch chart data
    chartData.value = await laporanStore.fetchChartData(reportParams)
  } catch (error) {
    console.error('Error fetching report:', error)
    showToast('Gagal memuat laporan', 'error')
  } finally {
    loading.value = false
  }
}

// Export report
const exportReport = async (format = 'excel') => {
  try {
    const params = {
      from: filters.value.from,
      to: filters.value.to,
      loket: filters.value.loket || undefined
    }
    
    await laporanStore.exportLaporan(params, format)
    
    // In a real app, this would trigger a file download
    showToast(`Laporan berhasil diekspor sebagai ${format}`, 'success')
  } catch (error) {
    console.error('Export error:', error)
    showToast('Gagal mengekspor laporan', 'error')
  }
}

// Handle time range change from chart
const handleTimeRangeChange = (timeRange) => {
  // Update date range based on selected time range
  const today = new Date()
  let from = new Date()
  
  switch (timeRange) {
    case 'daily':
      from = new Date(today)
      from.setDate(today.getDate() - 7) // Last 7 days
      break
    case 'monthly':
      from = new Date(today)
      from.setMonth(today.getMonth() - 1) // Last month
      break
    case 'yearly':
      from = new Date(today)
      from.setFullYear(today.getFullYear() - 1) // Last year
      break
  }
  
  filters.value.from = from.toISOString().split('T')[0]
  filters.value.to = today.toISOString().split('T')[0]
  
  // Fetch new data with updated dates
  fetchReportData()
}

// Format currency
const formatCurrency = (value) => {
  if (!value) return '0'
  return value.toLocaleString('id-ID')
}

// Toggle sidebar for mobile
const toggleSidebar = async () => {
  await nextTick() // Ensure DOM is updated
  if (sidebarRef.value) {
    sidebarRef.value.toggleSidebar()
  }
}

// Initialize with default data
onMounted(() => {
  fetchReportData()
})
</script>