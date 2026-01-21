<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    products: Array<{
        id: number;
        name: string;
        sku: string;
        batch_number: string;
        production_date: string;
        category: string;
    }>;
}>();
</script>

<template>
    <Head title="Quality Control" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between w-full">
                <h1 class="text-lg font-semibold text-gray-800">Products Pending QC</h1>
                <Link href="/qc/scan" class="btn-accent text-sm">📄 Scan Work Order</Link>
            </div>
        </template>

        <div v-if="products?.length" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div v-for="product in products" :key="product.id" class="content-card p-5 hover:shadow-xl transition-all">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">{{ product.name }}</h3>
                        <p class="text-gray-400 text-sm">SKU: {{ product.sku }}</p>
                    </div>
                    <span class="badge badge-pending">Pending</span>
                </div>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Batch</span>
                        <span class="text-gray-700 font-medium">{{ product.batch_number }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Category</span>
                        <span class="text-gray-700 font-medium">{{ product.category }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Production</span>
                        <span class="text-gray-700 font-medium">{{ new Date(product.production_date).toLocaleDateString() }}</span>
                    </div>
                </div>

                <Link :href="`/qc/check/${product.id}`" class="btn-primary w-full">
                    🔬 Start QC Check
                </Link>
            </div>
        </div>

        <div v-else class="content-card p-12 text-center">
            <div class="text-6xl mb-4">🎉</div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">All Caught Up!</h3>
            <p class="text-gray-500">No products pending quality control</p>
        </div>
    </AuthenticatedLayout>
</template>
