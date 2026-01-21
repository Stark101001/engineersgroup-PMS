<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface User { name: string; email: string; role: string; }

defineProps<{
    user: User;
    stats: Record<string, number>;
    recentQc: Array<any>;
    usersByRole: Record<string, number>;
}>();
</script>

<template>
    <Head title="Admin Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Dashboard</h1>
        </template>

        <!-- Welcome Banner - 3D -->
        <div class="welcome-banner">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome back, {{ user.name }}! 👋</h2>
                    <p class="text-white/80 text-sm">Monitor your production quality at a glance</p>
                </div>
                <Link href="/qc" class="btn-secondary text-sm">
                    🔬 Start QC Check
                </Link>
            </div>
        </div>

        <!-- Stats Grid - 3D Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-label">Active Users</p>
                        <p class="stat-card-value text-[#1A8CBA]">{{ stats.totalUsers }}</p>
                    </div>
                    <div class="stat-card-icon bg-gradient-to-br from-[#1A8CBA] to-[#147099]">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-label">Total Products</p>
                        <p class="stat-card-value">{{ stats.totalProducts }}</p>
                    </div>
                    <div class="stat-card-icon bg-gradient-to-br from-gray-500 to-gray-600">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-label">Pending QC</p>
                        <p class="stat-card-value text-[#F58220]">{{ stats.pendingQc }}</p>
                    </div>
                    <div class="stat-card-icon bg-gradient-to-br from-[#F58220] to-[#E06B10]">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-label">Approved Today</p>
                        <p class="stat-card-value text-emerald-500">{{ stats.approvedToday }}</p>
                    </div>
                    <div class="stat-card-icon bg-gradient-to-br from-emerald-500 to-emerald-600">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row -->
        <div class="grid grid-cols-3 gap-5 mb-6">
            <div class="stat-card">
                <p class="stat-card-label">Pending Despatch</p>
                <p class="stat-card-value">{{ stats.pendingDespatch }}</p>
            </div>
            <div class="stat-card">
                <p class="stat-card-label">Pending Gate</p>
                <p class="stat-card-value">{{ stats.pendingGate }}</p>
            </div>
            <div class="stat-card">
                <p class="stat-card-label">Low Stock Alerts</p>
                <p class="stat-card-value text-red-500">{{ stats.lowStockItems }}</p>
            </div>
        </div>

        <!-- Content Cards - 3D -->
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">
                        <span class="w-1.5 h-5 bg-[#1A8CBA] rounded-full"></span>
                        Users by Role
                    </h3>
                </div>
                <div class="content-card-body">
                    <div v-for="(count, role) in usersByRole" :key="role" class="flex items-center justify-between py-3 px-4 hover:bg-gray-50 rounded-xl transition-colors">
                        <span class="text-gray-700 capitalize font-medium">{{ role.replace('_', ' ') }}</span>
                        <span class="inline-flex items-center justify-center min-w-[32px] h-8 px-3 rounded-lg text-sm font-bold text-white bg-gradient-to-r from-[#1A8CBA] to-[#147099] shadow-md">
                            {{ count }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">
                        <span class="w-1.5 h-5 bg-[#F58220] rounded-full"></span>
                        Recent QC Activity
                    </h3>
                    <Link href="/qc" class="text-sm text-[#1A8CBA] hover:underline font-medium">View All →</Link>
                </div>
                <div class="content-card-body">
                    <div v-if="recentQc?.length" class="divide-y divide-gray-100">
                        <div v-for="qc in recentQc" :key="qc.id" class="flex items-center justify-between py-3 px-2 hover:bg-gray-50 rounded-lg transition-colors">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-gray-800 truncate">{{ qc.work_order?.invoice_number || qc.product?.name || 'Work Order' }}</p>
                                <p class="text-gray-400 text-xs">by {{ qc.supervisor?.name || 'Unknown' }}</p>
                            </div>
                            <span :class="[
                                'px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap ml-2',
                                qc.overall_status === 'approved' ? 'bg-green-100 text-green-700' : 
                                qc.overall_status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'
                            ]">
                                {{ qc.overall_status }}
                            </span>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-400">
                        <p class="text-sm">No recent activity</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
