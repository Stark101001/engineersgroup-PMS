<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

interface WorkOrder {
    id: number;
    wo_number: string;
    po_number: string | null;
    invoice_number: string;
    customer_name: string | null;
    quantity: number;
    unit: string | null;
    status: string;
    created_at: string;
    brand?: { name: string; code: string };
    plant?: { name: string };
    category?: { name: string };
}

defineProps<{
    workOrders: WorkOrder[];
}>();

function formatDate(dateString: string): string {
    return new Date(dateString).toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}
</script>

<template>
    <Head title="Pending QC" />
    
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-bold text-gray-800">Pending QC Inspections</h1>
        </template>

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <p class="text-gray-600">Work orders awaiting quality check</p>
                <Link
                    href="/workorders/create"
                    class="flex items-center gap-2 px-4 py-2.5 bg-[#1A8CBA] text-white rounded-xl font-medium hover:bg-[#147099] transition-colors shadow-lg shadow-[#1A8CBA]/20"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Work Order
                </Link>
            </div>

            <!-- Work Orders List -->
            <div v-if="workOrders.length > 0" class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Invoice / WO</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Brand</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Qty</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="wo in workOrders" :key="wo.id" class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ wo.invoice_number }}</p>
                                    <p class="text-xs text-gray-500">WO: {{ wo.wo_number }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ wo.brand?.name || 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ wo.category?.name || 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ wo.customer_name || '-' }}</td>
                            <td class="px-6 py-4 text-gray-900 font-medium">{{ wo.quantity }} {{ wo.unit || '' }}</td>
                            <td class="px-6 py-4 text-gray-500 text-sm">{{ formatDate(wo.created_at) }}</td>
                            <td class="px-6 py-4 text-right">
                                <Link
                                    :href="`/qc/workorder/${wo.id}`"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-[#39B54A] text-white rounded-lg font-medium text-sm hover:bg-[#2d9a3c] transition-colors shadow-lg shadow-[#39B54A]/20"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Start QC
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div v-else class="bg-white rounded-2xl shadow-lg p-12 text-center border border-gray-100">
                <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">All Caught Up!</h3>
                <p class="text-gray-500 mb-6">No work orders pending QC inspection.</p>
                <Link
                    href="/workorders/create"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1A8CBA] text-white rounded-xl font-medium hover:bg-[#147099] transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Create New Work Order
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
