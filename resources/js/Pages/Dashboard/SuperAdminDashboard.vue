<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface User { name: string; email: string; role: string; }
interface Plant { id: number; name: string; code: string; }
interface PlantStat { id: number; name: string; code: string; total: number; pending: number; dispatched: number; }

const props = defineProps<{
    user: User;
    plants: Plant[];
    selectedPlantId: number | null;
    stats: Record<string, number>;
    plantStats: PlantStat[];
}>();

const selectedPlant = ref(props.selectedPlantId);

watch(selectedPlant, (newVal) => {
    router.get('/dashboard', newVal ? { plant_id: newVal } : {}, { preserveState: true, preserveScroll: true });
});
</script>

<template>
    <Head title="Super Admin Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <h1 class="text-lg font-semibold text-gray-800">Super Admin Dashboard</h1>
                <select
                    v-model="selectedPlant"
                    class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-sm font-medium focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20"
                >
                    <option :value="null">All Units</option>
                    <option v-for="plant in plants" :key="plant.id" :value="plant.id">
                        🏭 {{ plant.name }} ({{ plant.code }})
                    </option>
                </select>
            </div>
        </template>

        <!-- Welcome Banner -->
        <div class="welcome-banner" style="background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%); box-shadow: 0 10px 40px -10px rgba(124, 58, 237, 0.5);">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome, {{ user.name }}! 👑</h2>
                    <p class="text-white/80 text-sm">
                        {{ selectedPlant ? `Viewing: ${plants.find(p => p.id === selectedPlant)?.name}` : 'Viewing: All Units' }}
                    </p>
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
                <p class="stat-card-label">Total Plants</p>
                <p class="stat-card-value text-indigo-500">{{ stats.totalPlants }}</p>
            </div>
            <div class="stat-card !p-3">
                <p class="stat-card-label">Active Users</p>
                <p class="stat-card-value text-teal-500">{{ stats.activeUsers }}</p>
            </div>
        </div>

        <!-- Plant Overview Cards -->
        <div class="content-card" v-if="!selectedPlant">
            <div class="content-card-header">
                <h3 class="content-card-title">
                    <span class="w-1.5 h-5 bg-purple-500 rounded-full"></span>
                    Unit Overview
                </h3>
            </div>
            <div class="p-4 md:p-5 grid md:grid-cols-3 gap-4">
                <div v-for="plant in plantStats" :key="plant.id" 
                    class="p-4 rounded-xl border border-gray-100 bg-gradient-to-br from-gray-50 to-white hover:shadow-md transition-shadow cursor-pointer"
                    @click="selectedPlant = plant.id"
                >
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-bold text-gray-800">🏭 {{ plant.name }}</h4>
                        <span class="text-xs font-medium text-gray-400 bg-gray-100 px-2 py-1 rounded">{{ plant.code }}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div>
                            <p class="text-lg font-bold text-[#1A8CBA]">{{ plant.total }}</p>
                            <p class="text-xs text-gray-400">Total</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-[#F58220]">{{ plant.pending }}</p>
                            <p class="text-xs text-gray-400">Pending</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-emerald-500">{{ plant.dispatched }}</p>
                            <p class="text-xs text-gray-400">Done</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
