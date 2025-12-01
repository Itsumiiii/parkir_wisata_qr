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
          <h1 class="text-2xl font-semibold text-gray-900 mb-6">Dashboard</h1>
          
          <!-- Stats Cards - Responsive grid -->
          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <StatCard 
              title="Tiket Hari Ini" 
              :value="stats.tiket_hari_ini || 0"
              icon="ticket"
            />
            <StatCard 
              title="Tiket Aktif" 
              :value="stats.tiket_aktif || 0"
              icon="active-ticket"
            />
            <StatCard 
              title="Pendapatan Hari Ini" 
              :value="formatCurrency(stats.pendapatan_hari_ini || 0)"
              icon="revenue"
            />
            <StatCard 
              title="Pendapatan Bulan Ini" 
              :value="formatCurrency(stats.pendapatan_bulan_ini || 0)"
              icon="monthly-revenue"
            />
          </div>
          
          <!-- Additional Stats - Stacked on mobile -->
          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 mb-8">
            <StatCard 
              title="Loket A (Parkir)" 
              :value="`${stats.tiket_loket_a || 0} tiket, Rp ${formatCurrency(stats.pendapatan_loket_a || 0)}`"
              icon="parkir"
              footer-text="Loket Parkir"
              footer-color="text-blue-600"
            />
            <StatCard 
              title="Loket B (Wisata)" 
              :value="`${stats.tiket_loket_b || 0} tiket, Rp ${formatCurrency(stats.pendapatan_loket_b || 0)}`"
              icon="wisata"
              footer-text="Loket Wisata"
              footer-color="text-cyan-600"
            />
          </div>
          
          <!-- Live Clock and Recent Tickets - Stacked on mobile -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-1">
              <LiveClock :current-time="currentTime" :current-date="currentDate" />
            </div>
            <div class="lg:col-span-2">
              <RecentTickets :tickets="recentTickets" />
            </div>
          </div>
          
          <!-- Quick Actions - Responsive grid -->
          <div class="bg-white shadow rounded-lg p-6 mb-8">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              <router-link 
                to="/buat-tiket"
                class="bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 rounded-lg p-4 text-center transition-colors"
              >
                <div class="text-indigo-600">
                  <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                  </svg>
                </div>
                <h4 class="mt-2 font-medium text-gray-900">Buat Tiket</h4>
              </router-link>
              
              <router-link 
                to="/daftar-tiket"
                class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 text-center transition-colors"
              >
                <div class="text-green-600">
                  <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                </div>
                <h4 class="mt-2 font-medium text-gray-900">Daftar Tiket</h4>
              </router-link>
              
              <router-link 
                to="/scan"
                class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 text-center transition-colors"
              >
                <div class="text-blue-600">
                  <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
                <h4 class="mt-2 font-medium text-gray-900">Scan QR</h4>
              </router-link>
              
              <router-link 
                to="/laporan"
                class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 text-center transition-colors"
              >
                <div class="text-purple-600">
                  <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                  </svg>
                </div>
                <h4 class="mt-2 font-medium text-gray-900">Laporan</h4>
              </router-link>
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
import { ref, onMounted, onUnmounted, nextTick } from 'vue'
import { useTiketStore } from '@/stores/tiket'
import { dashboardService } from '@/services/dashboardService'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'
import StatCard from '@/components/dashboard/StatCard.vue'
import LiveClock from '@/components/dashboard/LiveClock.vue'
import RecentTickets from '@/components/dashboard/RecentTickets.vue'

const tiketStore = useTiketStore()

// Initialize reactive variables
const stats = ref({})
const recentTickets = ref([])
const currentTime = ref('')
const currentDate = ref('')
let intervalId = null

// Reference to sidebar for mobile toggle
const sidebarRef = ref(null)

// Function to update the time
const updateTime = () => {
  const now = new Date()
  currentTime.value = now.toLocaleTimeString('id-ID')
  currentDate.value = now.toLocaleDateString('id-ID', { 
    weekday: 'long', 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric' 
  })
}

// Fetch dashboard stats
const fetchDashboardData = async () => {
  try {
    // Fetch stats
    const statsResponse = await dashboardService.getStats()
    stats.value = statsResponse.data
    
    // Fetch recent tickets
    const ticketsResponse = await dashboardService.getRecentTickets()
    recentTickets.value = ticketsResponse.data
  } catch (error) {
    console.error('Error fetching dashboard data:', error)
  }
}

// Toggle sidebar for mobile
const toggleSidebar = async () => {
  await nextTick() // Ensure DOM is updated
  if (sidebarRef.value) {
    sidebarRef.value.toggleSidebar()
  }
}

onMounted(() => {
  // Update time immediately
  updateTime()
  
  // Update time every second
  intervalId = setInterval(updateTime, 1000)
  
  // Fetch dashboard data
  fetchDashboardData()
})

onUnmounted(() => {
  // Clear interval when component is unmounted
  if (intervalId) {
    clearInterval(intervalId)
  }
})

const formatCurrency = (value) => {
  if (!value) return 'Rp 0'
  return 'Rp ' + value.toLocaleString('id-ID')
}
</script>