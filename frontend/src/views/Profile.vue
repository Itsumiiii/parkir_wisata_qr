<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <Sidebar />
    
    <div class="md:ml-64">
      <!-- Navbar -->
      <Navbar />
      
      <!-- Main Content -->
      <main class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-8">
          <h1 class="text-2xl font-semibold text-gray-900 mb-6">Profil Pengguna</h1>
          
          <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
              <h3 class="text-lg leading-6 font-medium text-gray-900">Informasi Akun</h3>
              <p class="mt-1 max-w-2xl text-sm text-gray-500">Detail informasi pengguna dan pengaturan akun.</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
              <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                  <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                  <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ user.nama_lengkap }}</dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                  <dt class="text-sm font-medium text-gray-500">Username</dt>
                  <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ user.username }}</dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                  <dt class="text-sm font-medium text-gray-500">Email</dt>
                  <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ user.email }}</dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                  <dt class="text-sm font-medium text-gray-500">Peran</dt>
                  <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <span 
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                      :class="roleClass(user.role)"
                    >
                      {{ user.role === 'admin' ? 'Administrator' : 'Petugas' }}
                    </span>
                  </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                  <dt class="text-sm font-medium text-gray-500">Status</dt>
                  <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <span 
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                      :class="user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                    >
                      {{ user.is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                  </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                  <dt class="text-sm font-medium text-gray-500">Tanggal Dibuat</dt>
                  <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ formatDate(user.created_at) }}</dd>
                </div>
              </dl>
            </div>
          </div>
          
          <!-- Change Password Section -->
          <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
              <h3 class="text-lg leading-6 font-medium text-gray-900">Ganti Kata Sandi</h3>
              <p class="mt-1 max-w-2xl text-sm text-gray-500">Perbarui kata sandi akun Anda.</p>
            </div>
            <div class="border-t border-gray-200 p-6">
              <form @submit.prevent="changePassword">
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                  <div class="sm:col-span-3">
                    <label for="current_password" class="block text-sm font-medium text-gray-700">Kata Sandi Saat Ini</label>
                    <input
                      type="password"
                      v-model="passwordForm.current_password"
                      id="current_password"
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    />
                  </div>
                  
                  <div class="sm:col-span-3">
                    <label for="new_password" class="block text-sm font-medium text-gray-700">Kata Sandi Baru</label>
                    <input
                      type="password"
                      v-model="passwordForm.new_password"
                      id="new_password"
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    />
                  </div>
                  
                  <div class="sm:col-span-3">
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi Baru</label>
                    <input
                      type="password"
                      v-model="passwordForm.new_password_confirmation"
                      id="new_password_confirmation"
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    />
                  </div>
                </div>
                
                <div class="mt-6 flex justify-end">
                  <button
                    type="submit"
                    :disabled="changingPassword"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                  >
                    {{ changingPassword ? 'Memproses...' : 'Simpan Perubahan' }}
                  </button>
                </div>
              </form>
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
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'

const authStore = useAuthStore()
const { showToast } = useToast()

const user = ref({})
const passwordForm = ref({
  current_password: '',
  new_password: '',
  new_password_confirmation: ''
})
const changingPassword = ref(false)

// Get current user
onMounted(() => {
  user.value = authStore.user
})

// Change password
const changePassword = async () => {
  if (passwordForm.value.new_password !== passwordForm.value.new_password_confirmation) {
    showToast('Kata sandi baru dan konfirmasi tidak cocok', 'error')
    return
  }
  
  changingPassword.value = true
  try {
    // In a real implementation, this would call an API to change the password
    // For now, we'll simulate the process
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    showToast('Kata sandi berhasil diubah', 'success')
    
    // Reset form
    passwordForm.value = {
      current_password: '',
      new_password: '',
      new_password_confirmation: ''
    }
  } catch (error) {
    console.error('Password change error:', error)
    showToast('Gagal mengubah kata sandi', 'error')
  } finally {
    changingPassword.value = false
  }
}

// Format date
const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

// Get role class
const roleClass = (role) => {
  return role === 'admin' 
    ? 'bg-purple-100 text-purple-800' 
    : 'bg-blue-100 text-blue-800'
}
</script>