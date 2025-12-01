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
          <h1 class="text-2xl font-semibold text-gray-900 mb-6">Buat Tiket Baru</h1>
          
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Ticket Creation Form -->
            <div class="lg:col-span-2">
              <TiketForm @success="onTicketCreated" @error="onError" />
            </div>
            
            <!-- Ticket Information Panel -->
            <div class="bg-white shadow rounded-lg p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Info Tiket</h3>
              
              <div class="space-y-4">
                <div class="border-b pb-4">
                  <h4 class="text-sm font-medium text-gray-500">Loket A - Parkir</h4>
                  <ul class="mt-2 space-y-1 text-sm text-gray-600">
                    <li>• Tiket untuk kendaraan bermotor</li>
                    <li>• Berlaku untuk durasi tertentu</li>
                    <li>• Denda berlaku jika melewati durasi</li>
                  </ul>
                </div>
                
                <div class="border-b pb-4">
                  <h4 class="text-sm font-medium text-gray-500">Loket B - Wisata</h4>
                  <ul class="mt-2 space-y-1 text-sm text-gray-600">
                    <li>• Tiket masuk kawasan wisata</li>
                    <li>• Tidak terbatas durasi</li>
                    <li>• Bisa untuk satu atau lebih pengunjung</li>
                  </ul>
                </div>
                
                <div>
                  <h4 class="text-sm font-medium text-gray-500">Catatan</h4>
                  <ul class="mt-2 space-y-1 text-sm text-gray-600">
                    <li>• Warga lokal bisa mendapatkan tiket gratis</li>
                    <li>• Harga bisa diatur secara manual jika diperlukan</li>
                    <li>• Kode tiket otomatis dibuat saat pembuatan</li>
                  </ul>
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
import { useRouter } from 'vue-router'
import { useToast } from '@/composables/useNotification'
import Navbar from '@/components/layout/Navbar.vue'
import Sidebar from '@/components/layout/Sidebar.vue'
import Footer from '@/components/layout/Footer.vue'
import TiketForm from '@/components/tiket/TiketForm.vue'

const router = useRouter()
const { showToast } = useToast()

const onTicketCreated = (ticket) => {
  showToast('Tiket berhasil dibuat!', 'success')
  
  // Optionally, redirect to view ticket or print ticket
  // router.push(`/tiket/${ticket.id}`)
}

const onError = (error) => {
  console.error('Ticket creation error:', error)
  showToast('Gagal membuat tiket. Silakan coba lagi.', 'error')
}
</script>