<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface Parameter {
    id: number;
    parameter_name: string;
    expected_value: string;
    actual_value: string;
    status: 'pass' | 'fail' | 'conditional' | 'pending';
    image_url: string | null;
    remarks: string;
}

interface WorkOrder {
    id: number;
    wo_number: string;
    po_number: string;
    invoice_number: string;
    quantity: number;
    unit: string;
    customer_name: string;
    status: string;
    brand: { name: string };
    plant: { name: string };
    category: { name: string };
}

interface QcCheck {
    id: number;
    overall_status: 'approved' | 'rejected' | 'conditional';
    check_date: string;
    remarks: string;
    supervisor: { name: string };
}

const props = defineProps<{
    workOrder: WorkOrder;
    qcCheck: QcCheck | null;
    parameters: Parameter[];
}>();

const getStatusBadge = (status: string) => {
    switch (status) {
        case 'pass':
        case 'approved':
            return 'bg-green-100 text-green-700';
        case 'fail':
        case 'rejected':
            return 'bg-red-100 text-red-700';
        case 'conditional':
            return 'bg-yellow-100 text-yellow-700';
        default:
            return 'bg-gray-100 text-gray-600';
    }
};

const formatDate = (dateStr: string) => {
    return new Date(dateStr).toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <Head :title="`QC Report - ${workOrder.invoice_number}`" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link href="/workorders" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h1 class="text-lg font-semibold text-gray-800">QC Report</h1>
                    <p class="text-gray-400 text-xs">{{ workOrder.invoice_number }}</p>
                </div>
            </div>
        </template>

        <!-- Work Order Details Card -->
        <div class="content-card p-6 mb-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Invoice #</p>
                    <p class="font-bold text-gray-800">{{ workOrder.invoice_number }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Work Order #</p>
                    <p class="font-medium">{{ workOrder.wo_number }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Customer</p>
                    <p class="font-medium">{{ workOrder.customer_name || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Status</p>
                    <span :class="['px-3 py-1 rounded-full text-sm font-medium', getStatusBadge(workOrder.status)]">
                        {{ workOrder.status.replace('_', ' ').toUpperCase() }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Brand</p>
                    <p class="font-medium">{{ workOrder.brand?.name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Plant</p>
                    <p class="font-medium">{{ workOrder.plant?.name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Category</p>
                    <p class="font-medium">{{ workOrder.category?.name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Quantity</p>
                    <p class="font-medium">{{ workOrder.quantity }} {{ workOrder.unit }}</p>
                </div>
            </div>
        </div>

        <!-- QC Check Summary -->
        <div v-if="qcCheck" class="content-card p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">QC Check Result</h2>
                <span :class="['px-4 py-2 rounded-full text-sm font-bold', getStatusBadge(qcCheck.overall_status)]">
                    {{ qcCheck.overall_status.toUpperCase() }}
                </span>
            </div>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Checked By</p>
                    <p class="font-medium text-[#1A8CBA]">{{ qcCheck.supervisor?.name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Check Date</p>
                    <p class="font-medium">{{ formatDate(qcCheck.check_date) }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase mb-1">Remarks</p>
                    <p class="font-medium">{{ qcCheck.remarks || 'No remarks' }}</p>
                </div>
            </div>
        </div>

        <!-- No QC Check Message -->
        <div v-else class="content-card p-8 text-center mb-6">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">No QC Check Found</h3>
            <p class="text-gray-500 mb-4">This work order hasn't been checked yet.</p>
            <Link :href="`/qc/workorder/${workOrder.id}`" class="btn-primary">
                Start QC Check
            </Link>
        </div>

        <!-- Parameter Details Table (Desktop) -->
        <div v-if="parameters.length > 0" class="hidden md:block content-card overflow-hidden">
            <div class="p-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800">Parameter Details</h2>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase w-8">#</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Parameter</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Expected</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Actual</th>
                        <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase w-24">Result</th>
                        <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase w-20">Image</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="(param, index) in parameters" :key="param.id" class="hover:bg-gray-50">
                        <td class="py-3 px-4 text-gray-400">{{ index + 1 }}</td>
                        <td class="py-3 px-4 font-medium text-gray-800">{{ param.parameter_name }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ param.expected_value || 'N/A' }}</td>
                        <td class="py-3 px-4 font-medium text-gray-800">{{ param.actual_value || '-' }}</td>
                        <td class="py-3 px-4 text-center">
                            <span :class="['px-2 py-1 rounded-full text-xs font-medium', getStatusBadge(param.status)]">
                                {{ param.status.toUpperCase() }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a v-if="param.image_url" :href="param.image_url" target="_blank" class="inline-block">
                                <img :src="param.image_url" :alt="param.parameter_name" class="w-10 h-10 rounded-lg object-cover hover:scale-105 transition-transform cursor-pointer shadow-sm" />
                            </a>
                            <span v-else class="text-gray-300">-</span>
                        </td>
                        <td class="py-3 px-4 text-gray-500 text-sm">{{ param.remarks || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Parameter Details Cards (Mobile) -->
        <div v-if="parameters.length > 0" class="md:hidden space-y-4">
            <h2 class="text-lg font-bold text-gray-800 px-2">Parameter Details</h2>
            <div v-for="(param, index) in parameters" :key="param.id" class="content-card p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-xs text-gray-400 font-mono">#{{ index + 1 }}</span>
                        <h4 class="font-bold text-gray-800">{{ param.parameter_name }}</h4>
                    </div>
                    <span :class="['px-2 py-1 rounded-full text-xs font-medium', getStatusBadge(param.status)]">
                        {{ param.status.toUpperCase() }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3 text-sm">
                    <div class="bg-gray-50 p-2 rounded">
                        <span class="block text-xs text-gray-400 uppercase">Expected</span>
                        <span class="font-medium text-gray-700">{{ param.expected_value || 'N/A' }}</span>
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <span class="block text-xs text-gray-400 uppercase">Actual</span>
                        <span class="font-medium text-gray-900">{{ param.actual_value || '-' }}</span>
                    </div>
                </div>

                <div v-if="param.image_url" class="mb-3">
                    <span class="block text-xs text-gray-400 uppercase mb-1">Image Evidence</span>
                    <a :href="param.image_url" target="_blank" class="block">
                        <img :src="param.image_url" class="w-full h-48 object-cover rounded-lg border border-gray-100" />
                    </a>
                </div>

                <div v-if="param.remarks" class="text-sm bg-yellow-50 text-yellow-800 p-2 rounded border border-yellow-100">
                    <span class="font-bold text-xs uppercase block mb-1">Remarks</span>
                    {{ param.remarks }}
                </div>
            </div>
        </div>

        <!-- Summary Footer -->
        <div v-if="parameters.length > 0" class="mt-6 flex gap-4 justify-center">
            <div class="bg-green-100 text-green-700 px-6 py-3 rounded-xl text-center">
                <p class="text-2xl font-bold">{{ parameters.filter(p => p.status === 'pass').length }}</p>
                <p class="text-xs uppercase">Pass</p>
            </div>
            <div class="bg-red-100 text-red-700 px-6 py-3 rounded-xl text-center">
                <p class="text-2xl font-bold">{{ parameters.filter(p => p.status === 'fail').length }}</p>
                <p class="text-xs uppercase">Fail</p>
            </div>
            <div class="bg-yellow-100 text-yellow-700 px-6 py-3 rounded-xl text-center">
                <p class="text-2xl font-bold">{{ parameters.filter(p => p.status === 'conditional').length }}</p>
                <p class="text-xs uppercase">Conditional</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-center gap-4">
            <Link href="/workorders" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                ← Back to Work Orders
            </Link>
            <button onclick="window.print()" class="px-6 py-2.5 bg-[#1A8CBA] text-white rounded-xl font-medium hover:bg-[#147099] transition-colors">
                🖨️ Print Report
            </button>
        </div>
    </AuthenticatedLayout>
</template>
