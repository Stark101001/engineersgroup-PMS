<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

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
    { title: 'Quality Control', description: 'Post-production quality checks', icon: '🔬', color: 'from-[#1A8CBA] to-[#147099]', roles: ['admin', 'supervisor'] },
    { title: 'Despatch Approval', description: 'Review and approve for delivery', icon: '📦', color: 'from-[#39B54A] to-[#2D9A3E]', roles: ['admin', 'despatch_manager'] },
    { title: 'Gate Verification', description: 'Final check before dispatch', icon: '🚪', color: 'from-[#F58220] to-[#E06B10]', roles: ['admin', 'gate_security'] },
    { title: 'Inward Materials', description: 'GRN creation and inspection', icon: '📥', color: 'from-[#8E44AD] to-[#7D3C98]', roles: ['admin', 'supervisor', 'store_manager'] },
    { title: 'Stock Management', description: 'Inventory tracking & alerts', icon: '📊', color: 'from-[#00A99D] to-[#008B80]', roles: ['admin', 'store_manager'] },
];

function hasAccess(moduleRoles: string[], userRole: string): boolean {
    return moduleRoles.includes(userRole) || userRole === 'admin';
}

function formatRole(role: string): string {
    return role.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
}

function getRoleBadge(role: string): string {
    const colors: Record<string, string> = {
        admin: 'bg-red-500/20 text-red-400 border-red-500/30',
        supervisor: 'bg-[#1A8CBA]/20 text-[#2BA3D4] border-[#1A8CBA]/30',
        despatch_manager: 'bg-[#39B54A]/20 text-[#6EE7B7] border-[#39B54A]/30',
        gate_security: 'bg-[#F58220]/20 text-[#FCD34D] border-[#F58220]/30',
        store_manager: 'bg-[#8E44AD]/20 text-[#D8B4FE] border-[#8E44AD]/30',
    };
    return colors[role] || 'bg-slate-500/20 text-slate-400';
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Stats Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 mb-10">
                    <div class="stat-card !p-3 md:!p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value">{{ stats?.pendingQc || 0 }}</p>
                                <p class="stat-card-label">Pending QC</p>
                            </div>
                            <div class="icon-box"><span class="text-2xl">🔬</span></div>
                        </div>
                    </div>

                    <div class="stat-card !p-3 md:!p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value" style="background: linear-gradient(135deg, #39B54A, #6EE7B7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ stats?.approvedToday || 0 }}</p>
                                <p class="stat-card-label">Approved Today</p>
                            </div>
                            <div class="icon-box"><span class="text-2xl">✅</span></div>
                        </div>
                    </div>

                    <div class="stat-card !p-3 md:!p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value" style="background: linear-gradient(135deg, #F58220, #FFC629); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ stats?.pendingDespatch || 0 }}</p>
                                <p class="stat-card-label">Pending Despatch</p>
                            </div>
                            <div class="icon-box"><span class="text-2xl">📦</span></div>
                        </div>
                    </div>

                    <div class="stat-card !p-3 md:!p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="stat-card-value" style="background: linear-gradient(135deg, #EF4444, #F97316); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ stats?.lowStockItems || 0 }}</p>
                                <p class="stat-card-label">Low Stock Alerts</p>
                            </div>
                            <div class="icon-box"><span class="text-2xl">⚠️</span></div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                    <span class="w-1 h-6 bg-gradient-to-b from-[#1A8CBA] to-[#F58220] rounded-full"></span>
                    Quick Actions
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template v-for="module in modules" :key="module.title">
                        <div v-if="hasAccess(module.roles, user.role)" class="module-card group">
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="icon-box-lg">
                                        <span class="text-3xl">{{ module.icon }}</span>
                                    </div>
                                    <div :class="`w-3 h-3 rounded-full bg-gradient-to-r ${module.color} animate-pulse`"></div>
                                </div>
                                <h4 class="text-xl font-bold text-white mb-2 group-hover:text-[#1A8CBA] transition-colors">{{ module.title }}</h4>
                                <p class="text-slate-400 text-sm mb-4">{{ module.description }}</p>
                                <div class="flex items-center text-[#1A8CBA] text-sm font-semibold">
                                    <span>Open Module</span>
                                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Recent Activity -->
                <div class="mt-10">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        <span class="w-1 h-6 bg-gradient-to-b from-[#F58220] to-[#FFC629] rounded-full"></span>
                        Recent Activity
                    </h3>
                    <div class="glass-card p-8">
                        <div class="text-center py-8 text-slate-400">
                            <div class="text-6xl mb-4 animate-float">📋</div>
                            <p class="text-lg font-medium">No recent activity yet</p>
                            <p class="text-sm mt-2">Start by performing a QC check or creating a GRN</p>
                            <button class="btn-primary mt-6">Get Started</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
