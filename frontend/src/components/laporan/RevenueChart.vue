<template>
  <div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Grafik Pendapatan</h3>
      <div class="flex space-x-2">
        <button
          @click="setTimeRange('daily')"
          :class="timeRange === 'daily' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700'"
          class="px-3 py-1 text-sm font-medium rounded-md"
        >
          Harian
        </button>
        <button
          @click="setTimeRange('monthly')"
          :class="timeRange === 'monthly' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700'"
          class="px-3 py-1 text-sm font-medium rounded-md"
        >
          Bulanan
        </button>
        <button
          @click="setTimeRange('yearly')"
          :class="timeRange === 'yearly' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700'"
          class="px-3 py-1 text-sm font-medium rounded-md"
        >
          Tahunan
        </button>
      </div>
    </div>
    
    <div class="h-80">
      <canvas ref="chartCanvas"></canvas>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue'
import {
  Chart as ChartJS,
  LineElement,
  PointElement,
  LineController,
  CategoryScale,
  LinearScale,
  Title,
  Tooltip,
  Legend
} from 'chart.js'

// Register Chart.js components
ChartJS.register(
  LineController,
  LineElement,
  PointElement,
  CategoryScale,
  LinearScale,
  Title,
  Tooltip,
  Legend
)

const props = defineProps({
  chartData: {
    type: Object,
    default: null
  }
})

// Define emit function BEFORE using it
const emit = defineEmits(['timeRangeChange'])

const timeRange = ref('daily')
const chartCanvas = ref(null)
let chartInstance = null

const setTimeRange = (range) => {
  timeRange.value = range
  // Emit event to notify parent component
  emit('timeRangeChange', range)
}

onMounted(() => {
  if (props.chartData) {
    renderChart()
  }
})

onUnmounted(() => {
  if (chartInstance) {
    chartInstance.destroy()
  }
})

watch(
  () => props.chartData,
  (newData) => {
    if (newData) {
      if (chartInstance) {
        chartInstance.destroy()
      }
      renderChart()
    }
  }
)

const renderChart = () => {
  if (!chartCanvas.value || !props.chartData) return

  const ctx = chartCanvas.value.getContext('2d')
  
  // Destroy existing chart if it exists
  if (chartInstance) {
    chartInstance.destroy()
  }
  
  chartInstance = new ChartJS(ctx, {
    type: 'line',
    data: {
      labels: props.chartData.labels || [],
      datasets: props.chartData.datasets || []
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        title: {
          display: true,
          text: 'Pendapatan Harian'
        },
        legend: {
          display: true,
          position: 'top'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return 'Rp ' + value.toLocaleString('id-ID')
            }
          }
        }
      }
    }
  })
}
</script>
