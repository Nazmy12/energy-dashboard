<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import ChartLine from '@/components/ui/chart/ChartLine.vue';
import MultiMetricChart from '@/components/ui/chart/MultiMetricChart.vue';
import EnergyPieChart from '@/components/ui/chart/EnergyPieChart.vue';
import { Calendar1 } from 'lucide-vue-next';
import { ref, computed } from 'vue';
import { Plug, Lightbulb, TreePine, Recycle, ThermometerSnowflake } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';


const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
];

const page = usePage();
const userName = computed(() => {
    const fullName = page.props.auth.user?.name ?? 'Guest';
    return fullName.split(' ')[0];
});

const view = ref<'day' | 'week' | 'month'>('day');

const chartTitle = computed(() => {
    if (view.value === 'day') return 'Energy Consumption (Daily)';
    if (view.value === 'week') return 'Energy Consumption (Weekly)';
    return 'Energy Consumption (Monthly)';
});

const labels = computed(() => {
    if (view.value === 'day') return ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    if (view.value === 'week') return ['W1', 'W2', 'W3', 'W4'];
    return ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
});

const values = computed(() => {
    if (view.value === 'day') return [50, 45, 70, 60, 90, 40, 80];
    if (view.value === 'week') return [250, 310, 290, 400];
    return [1200, 1400, 1300, 1500, 1650, 1420];
});

const realtimeStats = [
    { title: 'Total Load', value: '40.56 kWh', icon: Plug },
    { title: 'Total Production', value: '40.15 kWh', icon: Lightbulb },
    { title: 'Carbon-free Energy', value: '61%', icon: TreePine },
    { title: 'Renewable', value: '55%', icon: Recycle },
    { title: 'Carbon Intensity', value: '397 gCO₂eq/kWh', icon: ThermometerSnowflake },
];

const metricLabels = [
  '10:00', '10:05', '10:10', '10:15', '10:20', '10:25', '10:30', '10:35', '10:40',
];

const metricData = [
  {
    label: 'Voltage (V)',
    data: [220, 221, 219, 223, 222, 224, 225, 226, 224],
    borderColor: '#3b82f6',
    yAxisID: 'y-voltage',
  },
  {
    label: 'Current (A)',
    data: [1.2, 1.4, 1.3, 1.5, 1.6, 1.55, 1.52, 1.48, 1.45],
    borderColor: '#22c55e',
    yAxisID: 'y-current',
  },
  {
    label: 'Energy (kWh)',
    data: [0.05, 0.06, 0.065, 0.07, 0.075, 0.08, 0.085, 0.09, 0.095],
    borderColor: '#f97316',
    yAxisID: 'y-energy',
  },
];


</script>

<template>

    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="grid auto-rows-min grid-cols-2 gap-4">
            <div class="p-10">
                <h1 class="text-4xl font-serif font-semibold text-green-500">Energy Consumption</h1>
                <p class="font-serif">Smart Monitoring System</p>
            </div>

            <!-- Real-time Stats Card -->
            <div
                class="bg-gradient-to-r from-green-400 to-blue-500 p-5 rounded-xl text-white shadow-xl space-y-4 w-full border col-span-full overflow-hidden">
                <div class="mb-2 mt-15">
                    <h1 class="text-4xl font-semibold">Welcome back, {{ userName }}!</h1>
                    <p class="text-base">Here’s your energy summary for today.</p>
                </div>
                <div class="grid grid-flow-col grid-rows-3 gap-4">
                    <Card v-for="item in realtimeStats" :key="item.title"
                        class="bg-white/10 text-white border border-white/20 row-span-2 row-start-2 rounded-lg shadow-md p-4">
                        <CardHeader class="flex items-center gap-2">
                            <component :is="item.icon" class="w-5 h-5 text-white opacity-80" />
                            <CardTitle class="text-sm truncate">{{ item.title }}</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="text-xl font-bold">{{ item.value }}</p>
                        </CardContent>
                    </Card>
                </div>
            </div>

            <!-- Daily Energy Pie Chart -->
            <div class="rounded-xl border p-4 shadow-xl">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-2 flex items-center gap-2">
                    <Calendar1 class="w-5 h-5" />
                    Daily Energy Cost
                </h2>
                <EnergyPieChart />
            </div>

            <!-- Second Line Chart: Voltage, Current, Energy -->
            <div
                class="md:col-span-3 rounded-xl border p-4 min-h-[400px] bg-white shadow-xl dark:bg-background dark:border-border">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">
                        Live Voltage, Current & Energy
                    </h2>
                </div>
                <MultiMetricChart :labels="metricLabels" :datasets="metricData" title="Live Readings" />
            </div>
            
            <!-- Main Line Chart -->
            <div
                class="md:col-span-3 rounded-xl border p-4 min-h-[400px] bg-white shadow-xl dark:bg-background dark:border-border">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">
                        {{ chartTitle }}
                    </h2>
                    <select v-model="view" class="border rounded-md px-2 py-1 text-sm">
                        <option value="day">Day</option>
                        <option value="week">Week</option>
                        <option value="month">Month</option>
                    </select>
                </div>
                <ChartLine :title="chartTitle" :labels="labels" :values="values" />
            </div>

            


            <!-- Tips Box -->
            <div class="bg-yellow-100 p-3 rounded-md text-sm text-yellow-800 my-10 col-span-full">
                💡 Tip: Switch off idle devices to save 10% energy daily!
            </div>
        </div>
    </AppLayout>
</template>

<style>
/* Add custom styles here if needed */
</style>
