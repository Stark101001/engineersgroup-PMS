<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    readyForDespatch: Array<any>;
    completedDespatches: Array<any>;
}>();
</script>

<template>
    <Head title="Dispatch Management" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Dispatch Management</h1>
        </template>

        <div class="py-6">
            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Ready for Dispatch -->
                <div class="space-y-4">
                    <h2 class="text-lg font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                        Ready for Loading
                    </h2>
                    
                    <div v-if="readyForDespatch.length === 0" class="bg-white p-8 rounded-xl text-center text-gray-400">
                        <p>No invoices pending dispatch.</p>
                    </div>

                    <div v-for="wo in readyForDespatch" :key="wo.id" class="content-card p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-bold text-gray-900">{{ wo.invoice_number }}</h3>
                                <p class="text-sm text-gray-500">{{ wo.customer_name || 'No Customer' }}</p>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-medium">QC Approved</span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 mb-4">
                            <div>
                                <span class="block text-xs text-gray-400">Products</span>
                                {{ wo.category?.name || 'Unknown' }}
                            </div>
                            <div>
                                <span class="block text-xs text-gray-400">Quantity</span>
                                {{ wo.quantity }} {{ wo.unit }}
                            </div>
                        </div>

                        <Link :href="route('despatch.create', wo.id)" class="w-full btn-primary text-center block py-2">
                            Start Loading 🚚
                        </Link>
                    </div>
                </div>

                <!-- Completed History -->
                <div class="space-y-4">
                    <h2 class="text-lg font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        Recent Dispatches
                    </h2>

                    <div v-for="record in completedDespatches" :key="record.id" class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-medium text-gray-800">{{ record.work_order?.invoice_number }}</span>
                            <span class="text-xs text-gray-400">{{ new Date(record.dispatch_date).toLocaleDateString() }}</span>
                        </div>
                        <div class="text-sm text-gray-600">
                            <p>Vehicle: <span class="font-medium">{{ record.vehicle_number }}</span></p>
                            <p>Packets: {{ record.packet_count }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
