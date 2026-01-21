<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface User {
    name: string;
    email: string;
    role: string;
}

interface Stats {
    pendingQc: number;
    approvedToday: number;
    pendingDespatch: number;
    pendingGate: number;
    lowStockItems: number;
    pendingGrn: number;
}

defineProps<{
    user: User;
    stats: Stats;
}>();

const modules = [
    {
        title: 'Quality Control',
        description: 'Post-production quality checks with supervisor approval',
        icon: '🔬',
        route: 'qc.index',
        color: 'from-blue-500 to-cyan-500',
        roles: ['admin', 'supervisor'],
    },
    {
        title: 'Despatch Approval',
        description: 'Review and approve products for delivery',
        icon: '📦',
        route: 'despatch.index',
        color: 'from-emerald-500 to-teal-500',
        roles: ['admin', 'despatch_manager'],
    },
    {
        title: 'Gate Verification',
        description: 'Final verification before product leaves',
        icon: '🚪',
        route: 'gate.index',
        color: 'from-amber-500 to-orange-500',
        roles: ['admin', 'gate_security'],
    },
    {
        title: 'Inward Materials',
        description: 'GRN creation and inward QC inspection',
        icon: '📥',
        route: 'inward.index',
        color: 'from-purple-500 to-pink-500',
        roles: ['admin', 'supervisor', 'store_manager'],
    },
    {
        title: 'Stock Management',
        description: 'Inventory tracking, issue & receive stock',
        icon: '📊',
        route: 'stock.index',
        color: 'from-indigo-500 to-violet-500',
        roles: ['admin', 'store_manager'],
    },
];

function hasAccess(moduleRoles: string[], userRole: string): boolean {
    return moduleRoles.includes(userRole) || userRole === 'admin';
}

function getRoleBadgeColor(role: string): string {
    const colors: Record<string, string> = {
        admin: 'bg-red-500/20 text-red-400 border-red-500/30',
        supervisor: 'bg-blue-500/20 text-blue-400 border-blue-500/30',
        despatch_manager: 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
        gate_security: 'bg-amber-500/20 text-amber-400 border-amber-500/30',
        store_manager: 'bg-purple-500/20 text-purple-400 border-purple-500/30',
    };
    return colors[role] || 'bg-slate-500/20 text-slate-400 border-slate-500/30';
}

function formatRole(role: string): string {
    return role.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold gradient-text">
                        Hi Tech Group
                    </h2>
                    <p class="text-slate-400 text-sm mt-1">Production Management System</p>
                </div>
                <div class="flex items-center gap-4">
                    <span :class="['badge border', getRoleBadgeColor(user.role)]">
                        {{ formatRole(user.role) }}
                    </span>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <!-- Pending QC -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value">{{ stats?.pendingQc || 0 }}</p>
                                <p class="stat-card-label">Pending QC</p>
                            </div>
                            <div class="text-4xl opacity-50">🔬</div>
                        </div>
                    </div>

                    <!-- Approved Today -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value text-emerald-400" style="background: linear-gradient(to right, #10b981, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                    {{ stats?.approvedToday || 0 }}
                                </p>
                                <p class="stat-card-label">Approved Today</p>
                            </div>
                            <div class="text-4xl opacity-50">✅</div>
                        </div>
                    </div>

                    <!-- Pending Despatch -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value" style="background: linear-gradient(to right, #f59e0b, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                    {{ stats?.pendingDespatch || 0 }}
                                </p>
                                <p class="stat-card-label">Pending Despatch</p>
                            </div>
                            <div class="text-4xl opacity-50">📦</div>
                        </div>
                    </div>

                    <!-- Low Stock -->
                    <div class="stat-card">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value" style="background: linear-gradient(to right, #ef4444, #f97316); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                    {{ stats?.lowStockItems || 0 }}
                                </p>
                                <p class="stat-card-label">Low Stock Items</p>
                            </div>
                            <div class="text-4xl opacity-50">⚠️</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <h3 class="text-xl font-semibold text-white mb-6">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template v-for="module in modules" :key="module.title">
                        <div 
                            v-if="hasAccess(module.roles, user.role)"
                            class="module-card group"
                        >
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-4">
                                    <span class="text-4xl">{{ module.icon }}</span>
                                    <div :class="`w-3 h-3 rounded-full bg-gradient-to-r ${module.color}`"></div>
                                </div>
                                <h4 class="text-xl font-bold text-white mb-2 group-hover:text-blue-400 transition-colors">
                                    {{ module.title }}
                                </h4>
                                <p class="text-slate-400 text-sm mb-4">
                                    {{ module.description }}
                                </p>
                                <div class="flex items-center text-blue-400 text-sm font-medium">
                                    <span>Open Module</span>
                                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Recent Activity (placeholder) -->
                <div class="mt-10">
                    <h3 class="text-xl font-semibold text-white mb-6">Recent Activity</h3>
                    <div class="glass rounded-2xl p-6">
                        <div class="text-center py-8 text-slate-400">
                            <div class="text-5xl mb-4">📋</div>
                            <p class="text-lg">No recent activity yet</p>
                            <p class="text-sm mt-2">Start by performing a QC check or creating a GRN</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
