<script setup lang="ts">
import { Pie } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Tooltip,
  Legend,
  ArcElement,
} from 'chart.js'

ChartJS.register(Tooltip, Legend, ArcElement)

// Sample values
const mainPower = 236
const greenEnergy = 90
const total = mainPower + greenEnergy

const chartData = {
  labels: ['Main Power', 'Green Energy'],
  datasets: [
    {
      data: [mainPower, greenEnergy],
      backgroundColor: ['#f59e0b', '#10b981'], // orange, green
      borderWidth: 0,
    },
  ],
}

const chartOptions = {
  plugins: {
    legend: {
      display: false,
    },
    tooltip: {
      callbacks: {
        label: (tooltipItem: any) => {
          const value = tooltipItem.raw
          const percent = ((value / total) * 100).toFixed(0)
          return `${tooltipItem.label}: ${percent}%`
        },
      },
    },
  },
}
</script>

<template>
  <div class="rounded-xl border bg-white p-4 shadow dark:bg-background dark:border-border text-center">
    <div class="flex justify-center gap-4 mb-4">
      <div class="flex items-center gap-2 bg-orange-100 text-orange-600 px-3 py-1 rounded-md">
        <span class="w-3 h-3 rounded-full bg-[#f59e0b]"></span>
        <span class="font-semibold">Main Power</span>
        <span class="font-bold ml-2">{{ mainPower }}K IDR</span>
      </div>
      <div class="flex items-center gap-2 bg-green-100 text-green-600 px-3 py-1 rounded-md">
        <span class="w-3 h-3 rounded-full bg-[#10b981]"></span>
        <span class="font-semibold">Green Energy</span>
        <span class="font-bold ml-2">{{ greenEnergy }}K IDR</span>
      </div>
    </div>

    <div class="font-bold mb-2 text-lg">Total: {{ total }}K IDR</div>
    <div class="w-[200px] mx-auto">
      <Pie :data="chartData" :options="chartOptions" />
    </div>
  </div>
</template>
