<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

interface User { name: string; email: string; role: string; }

defineProps<{
    user: User;
    stats: Record<string, number>;
    pendingItems: Array<any>;
}>();
</script>

<template>
    <Head title="Despatch Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Despatch Approval</h1>
        </template>

        <!-- Welcome Banner -->
        <div class="welcome-banner" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); box-shadow: 0 10px 40px -10px rgba(16, 185, 129, 0.5);">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome back, {{ user.name }}! 📦</h2>
                    <p class="text-white/80 text-sm">Review and approve dispatches</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3">
                <p class="stat-card-label">Pending Approval</p>
                <p class="stat-card-value text-[#F58220]">{{ stats.pendingApproval }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Approved Today</p>
                <p class="stat-card-value text-emerald-500">{{ stats.myApprovedToday }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Rejected Today</p>
                <p class="stat-card-value text-red-500">{{ stats.myRejectedToday }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Ready for Gate</p>
                <p class="stat-card-value text-[#1A8CBA]">{{ stats.readyForGate }}</p>
            </div>
        </div>

        <!-- Pending Items -->
        <div class="content-card">
            <div class="content-card-header">
                <h3 class="content-card-title">
                    <span class="w-1.5 h-5 bg-[#F58220] rounded-full"></span>
                    Items Awaiting Approval
                </h3>
            </div>
            <div v-if="pendingItems?.length">
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>QC By</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in pendingItems" :key="item.id">
                                <td>
                                    <p class="font-medium text-gray-800">{{ item.product?.name }}</p>
                                    <p class="text-xs text-gray-400">{{ item.product?.sku }}</p>
                                </td>
                                <td>{{ item.supervisor?.name }}</td>
                                <td>{{ new Date(item.check_date).toLocaleDateString() }}</td>
                                <td class="space-x-2">
                                    <button class="btn-success text-xs py-1.5 px-3">✓ Approve</button>
                                    <button class="btn-danger text-xs py-1.5 px-3">✕ Reject</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List -->
                <div class="md:hidden p-4 space-y-4">
                    <div v-for="item in pendingItems" :key="item.id" class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ item.product?.name }}</h4>
                                <p class="text-xs text-gray-400">{{ item.product?.sku }}</p>
                            </div>
                            <span class="text-xs text-gray-400">{{ new Date(item.check_date).toLocaleDateString() }}</span>
                        </div>
                        <div class="text-sm text-gray-600 mb-4 p-2 bg-white rounded border border-gray-100">
                            QC by <span class="font-medium text-teal-600">{{ item.supervisor?.name }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <button class="btn-success text-sm py-2 justify-center">✓ Approve</button>
                            <button class="btn-danger text-sm py-2 justify-center">✕ Reject</button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="content-card-body text-center py-12 text-gray-400">
                <p class="text-4xl mb-2">📭</p>
                <p class="text-sm">No items pending approval</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
