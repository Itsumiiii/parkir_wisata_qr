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
          <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Daftar Tiket</h1>
            <router-link 
              to="/buat-tiket"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Buat Tiket Baru
            </router-link>
          </div>
          
          <!-- Filter Component -->
          <TiketFilter @apply-filters="applyFilters" />
          
          <!-- Ticket Table -->
          <TiketTable 
            :tickets="tickets"
            :pagination="pagination"
            @view="viewTicket"
            @print="printTicket"
            @change-page="changePage"
          />
        </div>
      </main>
      
      <!-- Footer -->
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useTiketStore } from '@/stores/tiket'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'
import TiketFilter from '@/components/tiket/TiketFilter.vue'
import TiketTable from '@/components/tiket/TiketTable.vue'

const router = useRouter()
const tiketStore = useTiketStore()
const { showToast } = useToast()

const tickets = ref([])
const pagination = ref(null)
const currentFilters = ref({})

// Fetch tickets with filters
const fetchTickets = async (filters = {}, page = 1) => {
  try {
    const params = {
      ...filters,
      page: page
    }
    
    const response = await tiketStore.fetchTickets(params)
    tickets.value = response.data || []
    pagination.value = {
      current_page: response.current_page,
      last_page: response.last_page,
      per_page: response.per_page,
      total: response.total,
      from: response.from,
      to: response.to,
      prev_page_url: response.prev_page_url,
      next_page_url: response.next_page_url
    }
  } catch (error) {
    console.error('Error fetching tickets:', error)
    showToast('Gagal memuat daftar tiket', 'error')
  }
}

// Apply filters
const applyFilters = (filters) => {
  currentFilters.value = filters
  fetchTickets(filters)
}

// Change page
const changePage = (page) => {
  fetchTickets(currentFilters.value, page)
}

// View ticket details
const viewTicket = (ticket) => {
  router.push(`/tiket/${ticket.id}`)
}

// Print ticket
const printTicket = (ticket) => {
  router.push(`/tiket/${ticket.id}/print`)
}

// Initialize component
onMounted(() => {
  fetchTickets()
})
</script>