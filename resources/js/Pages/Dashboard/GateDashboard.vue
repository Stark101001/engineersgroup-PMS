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
    <Head title="Gate Security Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Gate Verification</h1>
        </template>

        <!-- Welcome Banner -->
        <div class="welcome-banner" style="background: linear-gradient(135deg, #F58220 0%, #E06B10 100%); box-shadow: 0 10px 40px -10px rgba(245, 130, 32, 0.5);">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome back, {{ user.name }}! 🚪</h2>
                    <p class="text-white/80 text-sm">Verify and release approved dispatches</p>
                </div>
                <button class="btn-secondary text-sm">📷 Scan QR Code</button>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3">
                <p class="stat-card-label">Pending Verification</p>
                <p class="stat-card-value text-[#F58220]">{{ stats.pendingVerification }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Verified Today</p>
                <p class="stat-card-value text-emerald-500">{{ stats.verifiedToday }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">On Hold</p>
                <p class="stat-card-value text-red-500">{{ stats.holdToday }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Total Today</p>
                <p class="stat-card-value text-[#1A8CBA]">{{ stats.totalToday }}</p>
            </div>
        </div>

        <!-- Pending Items -->
        <div class="content-card">
            <div class="content-card-header">
                <h3 class="content-card-title">
                    <span class="w-1.5 h-5 bg-[#F58220] rounded-full"></span>
                    Ready for Dispatch
                </h3>
            </div>
            <div class="content-card-body space-y-4">
                <div v-if="pendingItems?.length">
                    <div v-for="item in pendingItems" :key="item.id" class="p-5 bg-gray-50 rounded-xl border border-gray-100 hover:border-[#1A8CBA]/50 transition-all">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="font-bold text-gray-800">{{ item.qc_check?.product?.name }}</p>
                                <p class="text-gray-400 text-sm">{{ item.qc_check?.product?.sku }}</p>
                            </div>
                            <span class="badge badge-approved">Approved</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                            <div>
                                <p class="text-gray-400 text-xs">Approved By</p>
                                <p class="text-gray-700 font-medium">{{ item.manager?.name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Destination</p>
                                <p class="text-gray-700 font-medium">{{ item.destination || 'Not specified' }}</p>
                            </div>
                        </div>
                        <button class="btn-success w-full">✓ Verify & Release</button>
                    </div>
                </div>
                <div v-else class="text-center py-12 text-gray-400">
                    <p class="text-4xl mb-2">🔒</p>
                    <p class="text-sm">No items pending verification</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
