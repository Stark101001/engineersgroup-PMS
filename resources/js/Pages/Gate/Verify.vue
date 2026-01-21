<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    workOrder: any;
    checks: { qc_approved: boolean; dispatch_recorded: boolean };
}>();

const form = useForm({
    status: 'verified',
    remarks: '',
    vehicle_number_plate: props.workOrder.despatch_record?.vehicle_number || '',
    gate_pass_image: ''
});

const canVerify = computed(() => props.checks.qc_approved && props.checks.dispatch_recorded);

const fileInput = ref<HTMLInputElement | null>(null);
const previewUrl = ref<string | null>(null);

function triggerFileInput() {
    fileInput.value?.click();
}

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        const reader = new FileReader();
        reader.onload = (e) => {
            previewUrl.value = e.target?.result as string;
            form.gate_pass_image = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    previewUrl.value = null;
    form.gate_pass_image = '';
    if (fileInput.value) fileInput.value.value = '';
}

function submit() {
    form.post(route('gate.store', props.workOrder.id));
}
</script>

<template>
    <Head title="Verify Invoice" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Security Check: {{ workOrder.invoice_number }}</h1>
        </template>

        <div class="max-w-2xl mx-auto py-6">
            <Link :href="route('gate.index')" class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                ← Back to List
            </Link>
            
            <div class="content-card p-6">
                <!-- Status Indicators -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div :class="['p-4 rounded-lg border text-center', checks.qc_approved ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200']">
                        <p class="text-sm font-medium uppercase tracking-wider mb-1">Quality Check</p>
                        <span class="text-2xl">{{ checks.qc_approved ? '✅ Approved' : '❌ Pending' }}</span>
                    </div>
                    <div :class="['p-4 rounded-lg border text-center', checks.dispatch_recorded ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200']">
                        <p class="text-sm font-medium uppercase tracking-wider mb-1">Loading Recorded</p>
                        <span class="text-2xl">{{ checks.dispatch_recorded ? '✅ Yes' : '❌ No' }}</span>
                    </div>
                </div>

                <!-- Details -->
                <div class="bg-gray-50 p-6 rounded-xl mb-8 space-y-3">
                     <div class="flex justify-between">
                        <span class="text-gray-500">Customer</span>
                        <span class="font-medium text-gray-900">{{ workOrder.customer_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Item</span>
                        <span class="font-medium text-gray-900">{{ workOrder.category?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Quantity</span>
                        <span class="font-medium text-gray-900">{{ workOrder.quantity }} {{ workOrder.unit }}</span>
                    </div>
                     <div class="flex justify-between text-sm pt-2 border-t border-gray-200 mt-2">
                        <span class="text-gray-500">Vehicle No (Dispatch):</span>
                        <span class="font-mono bg-white px-2 rounded border">{{ workOrder.despatch_record?.vehicle_number || '-' }}</span>
                    </div>
                </div>

                <!-- Verification Action -->
                <form @submit.prevent="submit" class="border-t border-gray-100 pt-6">
                    <div v-if="canVerify" class="space-y-4">
                         <div class="bg-green-50 text-green-800 p-4 rounded-lg mb-4 text-center font-medium">
                            System Checks Passed. Allowed to Exit.
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle Number Plate</label>
                            <input v-model="form.vehicle_number_plate" type="text" class="input-field" placeholder="Enter Vehicle Number" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gate Pass / Vehicle Image</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition-colors cursor-pointer" @click="triggerFileInput">
                                <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="handleFileChange" />
                                <div v-if="previewUrl" class="relative">
                                    <img :src="previewUrl" class="h-48 w-full object-cover rounded-lg mx-auto" />
                                    <button @click.stop="removeImage" class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full shadow hover:bg-red-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                                <div v-else>
                                    <span class="text-4xl block mb-2">📸</span>
                                    <p class="text-sm text-gray-500">Click to upload or capture photo</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Guard Remarks</label>
                            <textarea v-model="form.remarks" class="input-field" placeholder="Any comments..."></textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <button type="submit" @click="form.status = 'verified'" :disabled="form.processing" class="btn-primary w-full py-4 text-lg">
                                ALLOW EXIT
                            </button>
                            <button type="submit" @click="form.status = 'hold'" :disabled="form.processing" class="btn-secondary w-full py-4 text-lg bg-red-100 text-red-700 hover:bg-red-200">
                                HOLD
                            </button>
                        </div>
                    </div>

                    <div v-else class="text-center p-6 bg-red-50 text-red-700 rounded-lg">
                        <p class="font-bold text-lg mb-2">⛔ CANNOT VERIFY</p>
                        <p>Complete QC and Dispatch steps first.</p>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
