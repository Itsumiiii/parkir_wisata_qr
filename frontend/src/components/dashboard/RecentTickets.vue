<template>
  <div class="bg-white shadow overflow-hidden sm:rounded-md">
    <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Tiket Terbaru</h3>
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
          <div class="mt-2 sm:flex sm:justify-between">
            <div class="sm:flex">
              <div class="mr-6 flex items-center text-sm text-gray-500">
                <span class="capitalize">{{ ticket.loket === 'A' ? 'Parkir' : 'Wisata' }}</span>
              </div>
              <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                <span>{{ ticket.jenis_tiket?.nama_jenis || 'N/A' }}</span>
              </div>
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
              <span>{{ formatDate(ticket.tanggal_masuk) }}</span>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</template>

<script setup>

import dayjs from 'dayjs'

const props = defineProps({
  tickets: {
    type: Array,
    default: () => []
  }
})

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
</script>
