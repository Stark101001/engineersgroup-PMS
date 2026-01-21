<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    workOrders: Array<any>;
    filters: { search?: string };
}>();

const search = ref(props.filters.search || '');

function debounce(fn: Function, delay: number) {
    let timeoutId: ReturnType<typeof setTimeout>;
    return (...args: any[]) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
}

const handleSearch = debounce(() => {
    router.get(route('gate.index'), { search: search.value }, { preserveState: true, replace: true });
}, 300);
</script>

<template>
    <Head title="Exit Gate Verification" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Exit Gate Verification</h1>
        </template>

        <div class="max-w-7xl mx-auto py-6">
            
            <!-- Search -->
            <div class="mb-6 relative">
                <input 
                    v-model="search"
                    @input="handleSearch"
                    type="text" 
                    placeholder="Scan or Type Invoice Number..." 
                    class="w-full pl-12 pr-4 py-4 rounded-xl border-none shadow-sm text-lg focus:ring-2 focus:ring-[#1A8CBA]"
                />
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl">🔍</span>
            </div>

            <!-- List -->
            <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                <div v-for="wo in workOrders" :key="wo.id" class="content-card p-4 md:p-5 hover:shadow-md transition-all">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="font-bold text-lg text-gray-900">{{ wo.invoice_number }}</h3>
                        <span 
                            :class="['px-2 py-1 text-xs rounded-full font-bold uppercase', 
                                wo.status === 'dispatched' ? 'bg-green-100 text-green-700' : 
                                wo.status === 'in_despatch' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600']"
                        >
                            {{ wo.status.replace('_', ' ') }}
                        </span>
                    </div>

                    <div class="text-sm text-gray-600 space-y-1 mb-4">
                        <p><span class="text-gray-400">Customer:</span> {{ wo.customer_name }}</p>
                        <p><span class="text-gray-400">Product:</span> {{ wo.product?.name || wo.category?.name }}</p>
                        <p><span class="text-gray-400">Qty:</span> {{ wo.quantity }} {{ wo.unit }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs mb-4">
                        <div class="bg-gray-50 p-2 rounded border">
                            <span class="block text-gray-400 mb-1">QC Status</span>
                            <span v-if="['qc_approved', 'in_despatch', 'dispatched'].includes(wo.status)" class="text-green-600 font-bold flex items-center gap-1">
                                ✅ Passed
                            </span>
                            <span v-else-if="wo.status === 'pending_qc'" class="text-amber-500 font-bold flex items-center gap-1">
                                ⏳ Pending
                            </span>
                            <span v-else class="text-red-500 font-bold">❌ Rejected</span>
                        </div>
                        <div class="bg-gray-50 p-2 rounded border">
                            <span class="block text-gray-400 mb-1">Dispatch Status</span>
                            <span v-if="['in_despatch', 'dispatched'].includes(wo.status)" class="text-green-600 font-bold flex items-center gap-1">
                                🚛 Ready
                            </span>
                            <span v-else class="text-gray-400 font-bold flex items-center gap-1">
                                ⏳ Pending
                            </span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <Link 
                            :href="route('gate.verify', wo.id)" 
                            :class="[
                                'w-full text-center py-2 rounded-lg font-medium transition-all',
                                ['in_despatch'].includes(wo.status) 
                                    ? 'bg-[#1A8CBA] text-white hover:bg-[#147099] shadow-lg shadow-blue-200' 
                                    : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                            ]"
                            :as="['in_despatch'].includes(wo.status) ? 'a' : 'button'"
                            :disabled="!['in_despatch'].includes(wo.status)"
                        >
                            {{ ['in_despatch'].includes(wo.status) ? 'Verify Exit 🛡️' : 'Waiting for Dispatch ⏳' }}
                        </Link>
                    </div>
                </div>
            </div>

            <div v-if="workOrders.length === 0" class="text-center py-12 bg-white rounded-xl text-gray-400">
                <p class="text-lg">No invoices found matching criteria.</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
