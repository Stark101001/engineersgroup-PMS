<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps<{
    stats: Record<string, number>;
    materials: Array<{
        id: number; code: string; name: string; category: string; unit: string;
        current_stock: number; reorder_level: number; is_low_stock: boolean;
    }>;
}>();

const searchQuery = ref('');
const filterCategory = ref('all');

const filteredMaterials = computed(() => {
    let result = props.materials || [];
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(m => m.name.toLowerCase().includes(query) || m.code.toLowerCase().includes(query));
    }
    if (filterCategory.value === 'low') {
        result = result.filter(m => m.is_low_stock);
    }
    return result;
});
</script>

<template>
    <Head title="Stock Management" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Stock Management</h1>
        </template>

        <!-- Actions Bar -->
        <div class="flex justify-end mb-4">
             <Link href="/stock/issue" class="btn-accent text-sm flex items-center gap-2">
                📤 Issue Stock
            </Link>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-5 mb-6">
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-[#1A8CBA]">{{ stats.totalMaterials }}</p>
                        <p class="stat-card-label">Total Materials</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">📦</span></div>
                </div>
            </div>
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-[#F58220]">{{ stats.lowStockItems }}</p>
                        <p class="stat-card-label">Low Stock</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">⚠️</span></div>
                </div>
            </div>
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-red-500">{{ stats.outOfStock }}</p>
                        <p class="stat-card-label">Out of Stock</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">⛔</span></div>
                </div>
            </div>
            <div class="stat-card !p-3 md:!p-5">
                 <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-purple-600">{{ stats.pendingGrn }}</p>
                        <p class="stat-card-label">Pending GRN</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">📥</span></div>
                </div>
            </div>
        </div>

        <!-- Search -->
        <div class="flex gap-4 mb-6">
            <input v-model="searchQuery" type="text" class="input-field flex-1" placeholder="🔍 Search materials..." />
            <select v-model="filterCategory" class="input-field w-40">
                <option value="all">All</option>
                <option value="low">Low Stock</option>
            </select>
        </div>

        <!-- Materials Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div v-for="material in filteredMaterials" :key="material.id" :class="['content-card p-5', material.is_low_stock ? 'border-2 border-red-200' : '']">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-bold text-gray-800">{{ material.name }}</h4>
                        <p class="text-gray-400 text-xs">{{ material.code }}</p>
                    </div>
                    <span v-if="material.is_low_stock" class="badge badge-rejected">Low</span>
                </div>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-3xl font-bold" :class="material.is_low_stock ? 'text-red-500' : 'text-[#1A8CBA]'">{{ material.current_stock }}</p>
                        <p class="text-gray-400 text-xs">{{ material.unit }} (Min: {{ material.reorder_level }})</p>
                    </div>
                    <Link :href="`/stock/ledger/${material.id}`" class="text-[#1A8CBA] text-sm hover:underline font-medium">Ledger →</Link>
                </div>
            </div>
        </div>

        <div v-if="filteredMaterials.length === 0" class="content-card p-12 text-center">
            <div class="text-5xl mb-4">📦</div>
            <p class="text-gray-400">No materials found</p>
        </div>
    </AuthenticatedLayout>
</template>
