<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Create a new report',
        href: '/report/create',
    },
];

const form = useForm({
    class_name: '',
    date: new Date().toISOString().slice(0, 10),
    energy_type: 'Main Power',
    amount: '',
    remarks: ''
})

function submit() {
    form.post(route('report.store'))
}
</script>

<template>

    <Head title="Create Report" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <form @submit.prevent="submit" class="max-w-xl mx-auto space-y-4 p-6 bg-white rounded-xl shadow">
            <div>
                <label>Class Name</label>
                <input v-model="form.class_name" class="input" type="text" />
                <div v-if="form.errors.class_name" class="text-red-500">{{ form.errors.class_name }}</div>
            </div>

            <div>
                <label>Date</label>
                <input v-model="form.date" class="input" type="date" />
            </div>

            <div>
                <label>Energy Type</label>
                <select v-model="form.energy_type" class="input">
                    <option>Main Power</option>
                    <option>Green Energy</option>
                </select>
            </div>

            <div>
                <label>Amount (kWh)</label>
                <input v-model="form.amount" class="input" type="number" step="0.01" />
                <div v-if="form.errors.amount" class="text-red-500">{{ form.errors.amount }}</div>
            </div>

            <div>
                <label>Remarks</label>
                <textarea v-model="form.remarks" class="input" rows="3"></textarea>
            </div>

            <Button type="submit" :disabled="form.processing">
                Submit Report
            </Button>
        </form>
    </AppLayout>
</template>

<style scoped>
.input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 0.375rem;
    
}
</style>