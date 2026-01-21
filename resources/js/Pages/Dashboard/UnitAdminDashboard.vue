<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface User { name: string; email: string; role: string; }
interface Plant { id: number; name: string; code: string; }

const props = defineProps<{
    user: User;
    plant: Plant | null;
    stats: Record<string, number>;
    recentWorkOrders: Array<any>;
}>();
</script>

<template>
    <Head title="Unit Admin Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-2">
                <span class="text-2xl">🏭</span>
                <h1 class="text-lg font-semibold text-gray-800">{{ plant?.name || 'Unit' }} Dashboard</h1>
            </div>
        </template>

        <!-- Welcome Banner -->
        <div class="welcome-banner" style="background: linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%); box-shadow: 0 10px 40px -10px rgba(14, 165, 233, 0.5);">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome, {{ user.name }}! 🏭</h2>
                    <p class="text-white/80 text-sm">Managing: {{ plant?.name }} ({{ plant?.code }})</p>
                </div>
                <div class="flex gap-2">
                    <Link href="/work-orders" class="btn-secondary text-sm">📋 Work Orders</Link>
                    <Link href="/inward" class="btn-secondary text-sm">📥 Inward</Link>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3">
                <p class="stat-card-label">Total Work Orders</p>
                <p class="stat-card-value text-[#1A8CBA]">{{ stats.totalWorkOrders }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Pending QC</p>
                <p class="stat-card-value text-[#F58220]">{{ stats.pendingQc }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">QC Approved</p>
                <p class="stat-card-value text-emerald-500">{{ stats.qcApproved }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Dispatched</p>
                <p class="stat-card-value text-purple-500">{{ stats.dispatched }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3">
                <p class="stat-card-label">In Despatch</p>
                <p class="stat-card-value text-cyan-500">{{ stats.inDespatch }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Pending GRN</p>
                <p class="stat-card-value text-amber-500">{{ stats.pendingGrn }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">GRN Today</p>
                <p class="stat-card-value text-teal-500">{{ stats.grnToday }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Unit Users</p>
                <p class="stat-card-value text-indigo-500">{{ stats.unitUsers }}</p>
            </div>
        </div>

        <!-- Recent Work Orders -->
        <div class="content-card">
            <div class="content-card-header">
                <h3 class="content-card-title">
                    <span class="w-1.5 h-5 bg-[#1A8CBA] rounded-full"></span>
                    Recent Work Orders
                </h3>
                <Link href="/work-orders" class="text-sm text-[#1A8CBA] hover:underline font-medium">View All →</Link>
            </div>
            <div class="content-card-body space-y-3">
                <div v-if="recentWorkOrders?.length">
                    <div v-for="wo in recentWorkOrders" :key="wo.id" class="list-item flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-800">{{ wo.wo_number || wo.invoice_number }}</p>
                            <p class="text-gray-400 text-xs">{{ wo.customer_name }}</p>
                        </div>
                        <span :class="[
                            'badge',
                            wo.status === 'dispatched' ? 'badge-approved' :
                            wo.status === 'pending_qc' ? 'badge-pending' :
                            'bg-gray-100 text-gray-600'
                        ]">
                            {{ wo.status?.replace('_', ' ') }}
                        </span>
                    </div>
                </div>
                <div v-else class="text-center py-8 text-gray-400">
                    <p class="text-4xl mb-2">📭</p>
                    <p class="text-sm">No work orders yet</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
