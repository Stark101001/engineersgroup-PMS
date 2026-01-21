<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    brands: Array<{ id: number; name: string; code: string; plants_count: number; categories_count: number }>;
    stats: { brands: number; plants: number; categories: number; parameters: number };
}>();
</script>

<template>
    <Head title="QC Setup" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">QC Module Setup</h1>
        </template>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="stat-icon">🏢</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ stats.brands }}</p>
                        <p class="text-gray-500 text-sm">Brands</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="stat-icon">🏭</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ stats.plants }}</p>
                        <p class="text-gray-500 text-sm">Plants</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="stat-icon">📦</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ stats.categories }}</p>
                        <p class="text-gray-500 text-sm">Categories</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center gap-3">
                    <div class="stat-icon">📋</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ stats.parameters }}</p>
                        <p class="text-gray-500 text-sm">Parameters</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid md:grid-cols-3 gap-5 mb-6">
            <Link href="/admin/brands" class="content-card p-5 hover:shadow-xl transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white text-2xl">🏢</div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 group-hover:text-teal-600">Manage Brands</h3>
                        <p class="text-gray-400 text-sm">{{ stats.brands }} brands configured</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </Link>

            <Link href="/admin/plants" class="content-card p-5 hover:shadow-xl transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-white text-2xl">🏭</div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 group-hover:text-orange-600">Manage Plants</h3>
                        <p class="text-gray-400 text-sm">{{ stats.plants }} manufacturing plants</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </Link>

            <Link href="/admin/categories" class="content-card p-5 hover:shadow-xl transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white text-2xl">📦</div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 group-hover:text-purple-600">Product Categories</h3>
                        <p class="text-gray-400 text-sm">{{ stats.categories }} categories with {{ stats.parameters }} parameters</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </Link>
        </div>

        <!-- Brands List -->
        <div class="content-card p-5">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Your Brands</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="brand in brands" :key="brand.id" class="border border-gray-200 rounded-xl p-4 hover:border-teal-300 transition-colors">
                    <h3 class="font-bold text-gray-800 mb-1">{{ brand.name }}</h3>
                    <p class="text-gray-400 text-sm mb-3">Code: {{ brand.code }}</p>
                    <div class="flex gap-3 text-xs">
                        <span class="bg-teal-50 text-teal-700 px-2 py-1 rounded">{{ brand.plants_count }} Plants</span>
                        <span class="bg-purple-50 text-purple-700 px-2 py-1 rounded">{{ brand.categories_count }} Categories</span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
