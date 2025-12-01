<template>
  <div class="bg-white overflow-hidden shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Waktu Sekarang</h3>
      <div class="mt-2">
        <div class="text-3xl font-bold text-indigo-600">{{ currentTime }}</div>
        <div class="text-lg text-gray-500">{{ currentDate }}</div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const currentTime = ref('')
const currentDate = ref('')
let intervalId = null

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

onMounted(() => {
  // Update time immediately
  updateTime()
  
  // Update time every second
  intervalId = setInterval(updateTime, 1000)
})

onUnmounted(() => {
  // Clear interval when component is unmounted
  if (intervalId) {
    clearInterval(intervalId)
  }
})
</script>