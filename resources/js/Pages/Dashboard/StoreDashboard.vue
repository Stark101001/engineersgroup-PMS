<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface User { name: string; email: string; role: string; }

defineProps<{
    user: User;
    stats: Record<string, number>;
    lowStockItems: Array<any>;
    recentGrn: Array<any>;
}>();
</script>

<template>
    <Head title="Store Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Stock Management</h1>
        </template>

        <!-- Welcome Banner -->
        <div class="welcome-banner" style="background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%); box-shadow: 0 10px 40px -10px rgba(139, 92, 246, 0.5);">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome back, {{ user.name }}! 📊</h2>
                    <p class="text-white/80 text-sm">Manage your inventory efficiently</p>
                </div>
                <div class="flex gap-3">
                    <Link href="/inward/create" class="btn-secondary text-sm">📥 New GRN</Link>
                    <Link href="/stock/issue" class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-xl text-sm font-medium transition-all">📤 Issue</Link>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3">
                <p class="stat-card-label">Total Materials</p>
                <p class="stat-card-value text-[#1A8CBA]">{{ stats.totalMaterials }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Low Stock</p>
                <p class="stat-card-value text-[#F58220]">{{ stats.lowStockItems }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Out of Stock</p>
                <p class="stat-card-value text-red-500">{{ stats.outOfStock }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Pending GRN</p>
                <p class="stat-card-value">{{ stats.pendingGrn }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">GRN Today</p>
                <p class="stat-card-value text-emerald-500">{{ stats.grnToday }}</p>
            </div>
        </div>

        <!-- Content -->
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">
                        <span class="w-1.5 h-5 bg-red-500 rounded-full"></span>
                        Low Stock Alerts
                    </h3>
                    <Link href="/stock" class="text-sm text-[#1A8CBA] hover:underline font-medium">View All →</Link>
                </div>
                <div class="content-card-body space-y-3">
                    <div v-if="lowStockItems?.length">
                        <div v-for="item in lowStockItems" :key="item.id" class="p-4 bg-red-50 rounded-xl border border-red-100">
                            <div class="flex items-center justify-between mb-2">
                                <p class="font-medium text-gray-800">{{ item.name }}</p>
                                <span class="badge badge-rejected">Low</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Stock: <span class="text-red-500 font-bold">{{ item.current_stock }}</span></span>
                                <span class="text-gray-400">Min: {{ item.reorder_level }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-400">
                        <p class="text-4xl mb-2">✅</p>
                        <p class="text-sm">All stock levels healthy</p>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">
                        <span class="w-1.5 h-5 bg-purple-500 rounded-full"></span>
                        Recent GRN
                    </h3>
                    <Link href="/inward" class="text-sm text-[#1A8CBA] hover:underline font-medium">View All →</Link>
                </div>
                <div class="content-card-body space-y-3">
                    <div v-if="recentGrn?.length">
                        <div v-for="grn in recentGrn" :key="grn.id" class="list-item flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ grn.grn_number }}</p>
                                <p class="text-gray-400 text-xs">{{ grn.supplier?.name }}</p>
                            </div>
                            <span :class="['badge', grn.status === 'qc_approved' ? 'badge-approved' : 'badge-pending']">
                                {{ grn.status?.replace('_', ' ') }}
                            </span>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-400">
                        <p class="text-sm">No recent GRN</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
