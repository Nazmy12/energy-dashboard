<script setup lang="ts">
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  LineElement,
  CategoryScale,
  LinearScale,
  PointElement,
} from 'chart.js'
import { computed } from 'vue'
import type { ChartOptions } from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement)

const props = defineProps<{
  title?: string
  labels: string[]
  datasets: {
    label: string
    data: number[]
    borderColor: string
    yAxisID: string
  }[]
}>();

const chartData = computed(() => ({
  labels: props.labels,
  datasets: props.datasets,
}))

const chartOptions = computed<ChartOptions<'line'>>(() => ({
  responsive: true,
  plugins: {
    legend: { position: 'top' },
    title: {
      display: !!props.title,
      text: props.title ?? '',
    },
  },
  scales: {
    'y-voltage': {
      type: 'linear',
      position: 'left',
      title: {
        display: true,
        text: 'Voltage (V)',
      },
    },
    'y-current': {
      type: 'linear',
      position: 'right',
      title: {
        display: true,
        text: 'Current (A)',
      },
      grid: {
        drawOnChartArea: false,
      },
    },
    'y-energy': {
      type: 'linear',
      position: 'right',
      offset: true,
      title: {
        display: true,
        text: 'Energy (kWh)',
      },
      grid: {
        drawOnChartArea: false,
      },
    },
  },
}));


</script>

<template>
  <Line :data="chartData" :options="chartOptions" />
</template>
