<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    grns: {
        data: Array<{
            id: number;
            grn_number: string;
            receipt_date: string;
            status: string;
            supplier: { name: string };
            created_by: { name: string };
        }>;
    };
}>();

function getStatusBadge(status: string) {
    const badges: Record<string, string> = {
        'draft': 'bg-gray-100 text-gray-500',
        'pending_qc': 'badge-pending',
        'qc_approved': 'badge-approved',
        'qc_rejected': 'badge-rejected',
        'partial_approved': 'badge-pending',
        'stock_updated': 'badge-info',
    };
    return badges[status] || 'badge-pending';
}
</script>

<template>
    <Head title="Inward Materials" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Inward Materials</h1>
        </template>

        <div class="flex justify-end mb-4">
            <Link href="/inward/create" class="btn-primary text-sm flex items-center gap-2">
                📥 New GRN
            </Link>
        </div>

        <!-- Desktop View -->
        <div v-if="grns.data?.length" class="hidden md:block content-card overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>GRN Number</th>
                        <th>Supplier</th>
                        <th>Receipt Date</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="grn in grns.data" :key="grn.id">
                        <td class="font-medium text-gray-800">{{ grn.grn_number }}</td>
                        <td>{{ grn.supplier?.name }}</td>
                        <td>{{ new Date(grn.receipt_date).toLocaleDateString() }}</td>
                        <td>{{ grn.created_by?.name }}</td>
                        <td>
                            <span :class="['badge', getStatusBadge(grn.status)]">
                                {{ grn.status.replace('_', ' ') }}
                            </span>
                        </td>
                        <td>
                            <Link :href="`/inward/grn/${grn.id}`" class="text-[#1A8CBA] hover:underline font-medium text-sm">
                                View →
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Mobile View (Card List) -->
        <div v-if="grns.data?.length" class="md:hidden space-y-4">
            <div v-for="grn in grns.data" :key="grn.id" class="content-card p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ grn.grn_number }}</h3>
                        <p class="text-xs text-gray-400">{{ new Date(grn.receipt_date).toLocaleDateString() }}</p>
                    </div>
                    <span :class="['badge', getStatusBadge(grn.status)]">
                        {{ grn.status.replace('_', ' ') }}
                    </span>
                </div>
                
                <div class="space-y-2 mb-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-xs">Supplier</span>
                        <span class="font-medium text-gray-700">{{ grn.supplier?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                         <span class="text-gray-500 text-xs">Created By</span>
                         <span class="font-medium text-gray-700">{{ grn.created_by?.name }}</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-100 mt-2">
                    <Link :href="`/inward/grn/${grn.id}`" class="flex items-center justify-center w-full py-2 text-[#1A8CBA] font-medium bg-blue-50/50 rounded-lg hover:bg-blue-50 transition-colors text-sm">
                        View Details →
                    </Link>
                </div>
            </div>
        </div>

        <div v-else class="content-card p-12 text-center">
            <div class="text-6xl mb-4">📭</div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No GRN Records</h3>
            <p class="text-gray-500 mb-6">Create your first Goods Receipt Note</p>
            <Link href="/inward/create" class="btn-primary">📥 Create GRN</Link>
        </div>
    </AuthenticatedLayout>
</template>
