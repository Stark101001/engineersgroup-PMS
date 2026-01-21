<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CameraCapture from '@/Components/CameraCapture.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps<{
    product: { id: number; name: string; sku: string; batch_number: string; category: string; };
    parameterMasters: Array<{ id: number; name: string; check_type: string; expected_value: string; image_required: boolean; }>;
    qcCheck: any;
}>();

interface ParameterEntry {
    parameter_master_id: number;
    parameter_name: string;
    expected_value: string;
    actual_value: string;
    status: 'pending' | 'pass' | 'fail' | 'conditional';
    image: string;
    remarks: string;
}

const parameters = ref<ParameterEntry[]>(
    props.parameterMasters.map(pm => ({
        parameter_master_id: pm.id,
        parameter_name: pm.name,
        expected_value: pm.expected_value || '',
        actual_value: '',
        status: 'pending' as const,
        image: '',
        remarks: '',
    }))
);

const overallStatus = ref<'approved' | 'rejected' | 'conditional'>('approved');
const overallRemarks = ref('');
const isSubmitting = ref(false);
const activeCamera = ref<number | null>(null);

const allParametersChecked = computed(() => 
    parameters.value.every(p => p.status !== 'pending' && p.image)
);

function setStatus(index: number, status: 'pass' | 'fail' | 'conditional') {
    parameters.value[index].status = status;
}

function onImageCaptured(index: number, imageData: string) {
    parameters.value[index].image = imageData;
    activeCamera.value = null;
}

function submitQc() {
    if (isSubmitting.value) return;
    isSubmitting.value = true;

    router.post(`/qc/check/${props.product.id}`, {
        overall_status: overallStatus.value,
        remarks: overallRemarks.value,
        parameters: parameters.value,
    }, {
        onFinish: () => { isSubmitting.value = false; }
    });
}
</script>

<template>
    <Head :title="`QC Check - ${product.name}`" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">QC Check: {{ product.name }}</h1>
        </template>

        <!-- Product Info -->
        <div class="content-card p-5 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ product.name }}</h2>
                    <p class="text-gray-500 text-sm">SKU: {{ product.sku }} | Batch: {{ product.batch_number }}</p>
                </div>
                <span class="badge badge-pending">{{ product.category }}</span>
            </div>
        </div>

        <!-- Parameters -->
        <div class="space-y-4 mb-6">
            <div v-for="(param, index) in parameters" :key="index" class="content-card p-5">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ param.parameter_name }}</h3>
                        <p class="text-gray-400 text-sm">Expected: {{ param.expected_value || 'N/A' }}</p>
                    </div>
                    <span :class="['badge', 
                        param.status === 'pass' ? 'badge-approved' : 
                        param.status === 'fail' ? 'badge-rejected' : 
                        param.status === 'conditional' ? 'badge-pending' : 'bg-gray-100 text-gray-500']">
                        {{ param.status }}
                    </span>
                </div>

                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Actual Value</label>
                        <input v-model="param.actual_value" type="text" class="input-field" placeholder="Enter value" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Remarks</label>
                        <input v-model="param.remarks" type="text" class="input-field" placeholder="Optional" />
                    </div>
                </div>

                <!-- Camera Section -->
                <div class="mb-4">
                    <label class="block text-sm text-gray-500 mb-2">Photo Evidence (Required)</label>
                    <div v-if="param.image" class="relative">
                        <img :src="param.image" class="w-full h-32 object-cover rounded-xl" />
                        <button @click="param.image = ''" class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs">✕</button>
                    </div>
                    <div v-else-if="activeCamera === index">
                        <CameraCapture @capture="(img: string) => onImageCaptured(index, img)" @close="activeCamera = null" />
                    </div>
                    <button v-else @click="activeCamera = index" class="btn-secondary w-full">📷 Capture Photo</button>
                </div>

                <!-- Status Buttons -->
                <div class="flex gap-2">
                    <button @click="setStatus(index, 'pass')" :class="['flex-1 py-2 rounded-xl font-medium text-sm transition-all', param.status === 'pass' ? 'bg-emerald-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-emerald-50']">✓ Pass</button>
                    <button @click="setStatus(index, 'fail')" :class="['flex-1 py-2 rounded-xl font-medium text-sm transition-all', param.status === 'fail' ? 'bg-red-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-red-50']">✕ Fail</button>
                    <button @click="setStatus(index, 'conditional')" :class="['flex-1 py-2 rounded-xl font-medium text-sm transition-all', param.status === 'conditional' ? 'bg-amber-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-amber-50']">⚠ Conditional</button>
                </div>
            </div>
        </div>

        <!-- Final Decision -->
        <div class="content-card p-5 mb-6">
            <h3 class="font-bold text-gray-800 mb-4">Final Decision</h3>
            <div class="grid md:grid-cols-3 gap-3 mb-4">
                <button @click="overallStatus = 'approved'" :class="['py-3 rounded-xl font-medium transition-all', overallStatus === 'approved' ? 'bg-emerald-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600']">✓ Approve</button>
                <button @click="overallStatus = 'rejected'" :class="['py-3 rounded-xl font-medium transition-all', overallStatus === 'rejected' ? 'bg-red-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600']">✕ Reject</button>
                <button @click="overallStatus = 'conditional'" :class="['py-3 rounded-xl font-medium transition-all', overallStatus === 'conditional' ? 'bg-amber-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600']">⚠ Conditional</button>
            </div>
            <textarea v-model="overallRemarks" class="input-field" rows="2" placeholder="Overall remarks..."></textarea>
        </div>

        <button @click="submitQc" :disabled="!allParametersChecked || isSubmitting" class="btn-primary w-full py-4 text-base disabled:opacity-50">
            {{ isSubmitting ? 'Submitting...' : '✓ Submit QC Check' }}
        </button>
    </AuthenticatedLayout>
</template>
