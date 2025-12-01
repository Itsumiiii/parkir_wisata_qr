<template>
  <nav class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <button
            type="button"
            class="mr-3 inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 md:hidden"
            @click="toggleSidebar"
          >
            <span class="sr-only">Open sidebar</span>
            <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div class="flex-shrink-0 flex items-center">
            <h1 class="text-xl font-bold text-indigo-600">Sistem Tiket QR</h1>
          </div>
          <div class="hidden md:ml-6 md:flex md:space-x-8">
            <!-- Navigation items will go here -->
          </div>
        </div>
        <div class="flex items-center">
          <div class="ml-3 relative">
            <div class="flex items-center space-x-4">
              <span class="text-gray-700">{{ user?.nama_lengkap }}</span>
              <button 
                @click="logout"
                class="ml-4 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium"
              >
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Define emit for sidebar toggle (defineEmits is a compiler macro and doesn't need to be imported)
const emit = defineEmits(['toggleSidebar'])

const router = useRouter()
const authStore = useAuthStore()

const user = ref(null)

onMounted(() => {
  user.value = authStore.user
})

const logout = async () => {
  await authStore.logout()
  router.push('/login')
}

const toggleSidebar = () => {
  emit('toggleSidebar')
}
</script>