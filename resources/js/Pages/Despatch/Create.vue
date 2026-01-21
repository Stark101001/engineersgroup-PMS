<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CameraCapture from '@/Components/CameraCapture.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    workOrder: any;
}>();

const showCamera = ref(false);
const form = useForm({
    packet_count: '',
    vehicle_number: '',
    loading_image: '',
    remarks: ''
});

function handleCapture(imageData: string) {
    form.loading_image = imageData;
    showCamera.value = false;
}

function submit() {
    form.post(route('despatch.store', props.workOrder.id));
}
</script>

<template>
    <Head title="Record Dispatch" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('despatch.index')" class="text-gray-400 hover:text-gray-600">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <h1 class="text-xl font-semibold text-gray-800">Record Loading</h1>
            </div>
        </template>

        <div class="max-w-lg mx-auto py-6">
            <div class="content-card p-6">
                <!-- Info Summary -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6 text-sm">
                    <p class="mb-1"><span class="text-gray-500 w-24 inline-block">Invoice:</span> <span class="font-bold">{{ workOrder.invoice_number }}</span></p>
                    <p class="mb-1"><span class="text-gray-500 w-24 inline-block">Customer:</span> {{ workOrder.customer_name }}</p>
                    <p><span class="text-gray-500 w-24 inline-block">Order Qty:</span> {{ workOrder.quantity }} {{ workOrder.unit }}</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Packets Loaded <span class="text-red-500">*</span></label>
                        <input v-model="form.packet_count" type="number" class="input-field" placeholder="Number of packets/boxes" required />
                        <p v-if="form.errors.packet_count" class="text-red-500 text-xs mt-1">{{ form.errors.packet_count }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle Number <span class="text-red-500">*</span></label>
                        <input v-model="form.vehicle_number" type="text" class="input-field" placeholder="GA-01-AB-1234" required />
                        <p v-if="form.errors.vehicle_number" class="text-red-500 text-xs mt-1">{{ form.errors.vehicle_number }}</p>
                    </div>

                    <!-- Loading Image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Loading Proof <span class="text-red-500">*</span></label>
                        
                        <div v-if="form.loading_image" class="relative">
                            <img :src="form.loading_image" class="w-full h-48 object-cover rounded-lg border border-gray-200" />
                            <button type="button" @click="form.loading_image = ''" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 w-8 h-8 flex items-center justify-center shadow-md">
                                ×
                            </button>
                        </div>
                        
                        <button v-else type="button" @click="showCamera = true" class="w-full h-32 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center text-gray-400 hover:border-[#F58220] hover:text-[#F58220] transition-colors bg-gray-50">
                            <span class="text-2xl mb-1">📷</span>
                            <span class="text-sm">Click to Capture Photo</span>
                        </button>
                         <p v-if="form.errors.loading_image" class="text-red-500 text-xs mt-1">{{ form.errors.loading_image }}</p>
                    </div>
                    
                    <div>
                         <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                         <textarea v-model="form.remarks" class="input-field h-24" placeholder="Optional notes..."></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" :disabled="form.processing" class="btn-primary w-full">
                            {{ form.processing ? 'Saving...' : 'Confirm Dispatch' }}
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <CameraCapture v-if="showCamera" @capture="handleCapture" @close="showCamera = false" />
    </AuthenticatedLayout>
</template>
