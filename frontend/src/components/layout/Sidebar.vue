<template>
  <!-- Mobile sidebar backdrop -->
  <div 
    v-if="isMobile && sidebarOpen" 
    class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 transition-opacity md:hidden"
    @click="closeSidebar"
  ></div>

  <!-- Sidebar -->
  <div 
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-md transform transition-transform duration-300 ease-in-out"
    :class="{ '-translate-x-full': isMobile && !sidebarOpen, 'translate-x-0': !isMobile || (isMobile && sidebarOpen) }"
  >
    <div class="flex flex-col h-full">
      <!-- Logo -->
      <div class="flex items-center justify-center h-16 border-b">
        <h2 class="text-lg font-semibold text-gray-800">Menu Utama</h2>
      </div>
      
      <!-- Navigation -->
      <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
        <router-link 
          v-for="item in navigationItems" 
          :key="item.name"
          :to="item.href"
          class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-colors"
          :class="[
            $route.path === item.href 
              ? 'bg-indigo-100 text-indigo-700' 
              : 'text-gray-600 hover:bg-gray-100'
          ]"
          @click="closeSidebar"
        >
          <component :is="item.icon" class="w-5 h-5 mr-3" />
          {{ item.name }}
        </router-link>
      </nav>
      
      <!-- User info -->
      <div class="p-4 border-t">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
              <span class="text-indigo-800 font-medium">{{ userInitials }}</span>
            </div>
          </div>
          <div class="ml-3 overflow-hidden">
            <p class="text-sm font-medium text-gray-900">{{ user?.nama_lengkap }}</p>
            <p class="text-xs text-gray-500 capitalize">{{ user?.role }}</p>
          </div>
        </div>
        <button 
          @click="logout"
          class="w-full mt-3 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium"
        >
          Logout
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Import icons
import { 
  HomeIcon, 
  TicketIcon, 
  QrCodeIcon, 
  ChartBarIcon, 
  DocumentTextIcon,
  ArrowRightOnRectangleIcon
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const router = useRouter()
const user = computed(() => authStore.user)

// Reactive variables for sidebar state
const sidebarOpen = ref(false)
const isMobile = ref(false)

// Check if mobile view
const checkIsMobile = () => {
  isMobile.value = window.innerWidth < 768
  if (!isMobile.value) {
    sidebarOpen.value = true // Always open on desktop
  } else {
    sidebarOpen.value = false // Closed on mobile by default
  }
}

// Initialize mobile check
onMounted(() => {
  checkIsMobile()
  window.addEventListener('resize', checkIsMobile)
})

onUnmounted(() => {
  window.removeEventListener('resize', checkIsMobile)
})

// Public method to toggle sidebar (for parent components)
defineExpose({
  toggleSidebar: () => {
    if (isMobile.value) {
      sidebarOpen.value = !sidebarOpen.value
    } else {
      sidebarOpen.value = false // Can toggle on desktop too if needed
    }
  }
})

// Methods to manage sidebar
const closeSidebar = () => {
  if (isMobile.value) {
    sidebarOpen.value = false
  }
}

const logout = async () => {
  await authStore.logout()
  router.push('/login')
}

const userInitials = computed(() => {
  if (!user.value?.nama_lengkap) return '?'
  return user.value.nama_lengkap.split(' ').map(n => n[0]).join('').toUpperCase()
})

const navigationItems = [
  { name: 'Dashboard', href: '/dashboard', icon: HomeIcon },
  { name: 'Buat Tiket', href: '/buat-tiket', icon: TicketIcon },
  { name: 'Daftar Tiket', href: '/daftar-tiket', icon: DocumentTextIcon },
  { name: 'Scan QR', href: '/scan', icon: QrCodeIcon },
  { name: 'Laporan', href: '/laporan', icon: ChartBarIcon },
  { name: 'Log Scan', href: '/log-scan', icon: DocumentTextIcon },
]
</script>