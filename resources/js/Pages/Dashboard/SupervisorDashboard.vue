<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface User { name: string; email: string; role: string; }

defineProps<{
    user: User;
    stats: Record<string, number>;
    pendingProducts: Array<any>;
    myRecentQc: Array<any>;
}>();
</script>

<template>
    <Head title="Supervisor Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Quality Control</h1>
        </template>

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome back, {{ user.name }}! 🔬</h2>
                    <p class="text-white/80 text-sm">Ready for your next quality inspection?</p>
                </div>
                <Link href="/qc" class="btn-secondary text-sm">
                    🔬 Start New QC
                </Link>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3">
                <p class="stat-card-label">Pending QC</p>
                <p class="stat-card-value text-[#F58220]">{{ stats.pendingQc }}</p>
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
                <p class="stat-card-label">Total Today</p>
                <p class="stat-card-value text-[#1A8CBA]">{{ stats.totalChecksToday }}</p>
            </div>
        </div>

        <!-- Content -->
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">
                        <span class="w-1.5 h-5 bg-[#F58220] rounded-full"></span>
                        Products Awaiting QC
                    </h3>
                    <span class="badge badge-pending">{{ pendingProducts?.length || 0 }}</span>
                </div>
                <div class="content-card-body space-y-3">
                    <div v-if="pendingProducts?.length">
                        <div v-for="product in pendingProducts" :key="product.id" class="list-item flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ product.name }}</p>
                                <p class="text-gray-400 text-xs">SKU: {{ product.sku }}</p>
                            </div>
                            <Link :href="`/qc/check/${product.id}`" class="btn-primary text-xs py-1.5 px-3">Check</Link>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-400">
                        <p class="text-4xl mb-2">🎉</p>
                        <p class="text-sm">All products checked!</p>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">
                        <span class="w-1.5 h-5 bg-emerald-500 rounded-full"></span>
                        My Recent Checks
                    </h3>
                </div>
                <div class="content-card-body space-y-3">
                    <div v-if="myRecentQc?.length">
                        <div v-for="qc in myRecentQc" :key="qc.id" class="list-item flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ qc.product?.name }}</p>
                                <p class="text-gray-400 text-xs">{{ new Date(qc.check_date).toLocaleDateString() }}</p>
                            </div>
                            <span :class="['badge', qc.overall_status === 'approved' ? 'badge-approved' : 'badge-rejected']">
                                {{ qc.overall_status }}
                            </span>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-400">
                        <p class="text-sm">No recent checks</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <Link href="/inward" class="btn-secondary">📥 Inward QC ({{ stats.pendingInwardQc }})</Link>
        </div>
    </AuthenticatedLayout>
</template>
