<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue';
import { Alert, AlertTitle, AlertDescription } from '@/components/ui/alert'
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import { Rocket } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Report',
        href: '/report',
    },
];

interface Report {
    id: number,
    class_name: string,
    date: number,
    energy_type: string,
    amount: number,
    remarks: string,
}

interface Props {
    reports: Report[];
}

//get props from inertia
const props = defineProps<Props>();


const page = usePage()
</script>

<template>

    <Head title="Report" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <!-- Flash message alert -->
        <div v-if="page.props.flash?.message" class="mb-4">      
            <Alert>
                <Rocket class="h-4 w-4" />
                <AlertTitle>Notification!</AlertTitle>
                <AlertDescription>
                    {{ page.props.flash.message }}
                </AlertDescription>
            </Alert>
        </div>

        <div>
            <Table>
                <TableCaption>A list of your recent reports.</TableCaption>
                <TableHeader>
                    <TableRow>
                        <TableHead class="w-[100px]">
                            ID
                        </TableHead>
                        <TableHead>Class Name</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead>Energy Type</TableHead>
                        <TableHead>Amount(kWh)</TableHead>
                        <TableHead>Remarks</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="reports in props.reports" :key="reports.id">
                        <TableCell>{{ reports.id }}</TableCell>
                        <TableCell>{{ reports.class_name }}</TableCell>
                        <TableCell>{{ reports.date }}</TableCell>
                        <TableCell>{{ reports.energy_type }}</TableCell>
                        <TableCell>{{ reports.amount }}</TableCell>
                        <TableCell>{{ reports.remarks }}</TableCell>
                        
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <!-- Button -->
        <div class="m-10">
            <Link :href="route('report.create')">
            <Button>Create a report</Button>
            </Link>
        </div>
    </AppLayout>
</template>