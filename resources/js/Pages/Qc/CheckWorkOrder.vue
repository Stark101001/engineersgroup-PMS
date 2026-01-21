<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CameraCapture from '@/Components/CameraCapture.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

interface ParameterTemplate {
    id: number;
    name: string;
    code: string;
    type: 'text' | 'number' | 'boolean' | 'select' | 'image';
    unit: string;
    expected_value: string;
    min_value: string;
    max_value: string;
    options: string[];
    is_mandatory: boolean;
    requires_image: boolean;
}

interface WorkOrder {
    id: number;
    wo_number: string;
    po_number: string;
    invoice_number: string;
    quantity: number;
    unit: string;
    customer_name: string;
    brand: { name: string };
    plant: { name: string };
    category: { name: string };
}

const props = defineProps<{
    workOrder: WorkOrder;
    parameterTemplates: ParameterTemplate[];
    qcCheck: any;
}>();

const showCamera = ref(false);
const currentParamIndex = ref(-1);

// Popup modal state
const showResultModal = ref(false);
const resultModalType = ref<'success' | 'error'>('success');
const resultModalMessage = ref('');

const form = useForm({
    overall_status: 'approved',
    remarks: '',
    parameters: (props.parameterTemplates || []).map(t => ({
        template_id: t.id,
        parameter_name: t.name,
        expected_value: t.expected_value || '',
        actual_value: '',
        status: 'pending' as 'pass' | 'fail' | 'conditional' | 'pending',
        image: '',
        remarks: '',
    })),
});

const passCount = computed(() => form.parameters.filter(p => p.status === 'pass').length);
const failCount = computed(() => form.parameters.filter(p => p.status === 'fail').length);
const pendingCount = computed(() => form.parameters.filter(p => p.status === 'pending').length);
// Allow submission if there are no parameters or all parameters are checked
const allChecked = computed(() => form.parameters.length === 0 || pendingCount.value === 0);

function openCamera(index: number) {
    currentParamIndex.value = index;
    showCamera.value = true;
}

function handleCapture(imageData: string) {
    if (currentParamIndex.value >= 0) {
        form.parameters[currentParamIndex.value].image = imageData;
    }
    showCamera.value = false;
    currentParamIndex.value = -1;
}

function setStatus(index: number, status: 'pass' | 'fail' | 'conditional') {
    form.parameters[index].status = status;
    
    // Auto-set overall status
    if (form.parameters.some(p => p.status === 'fail')) {
        form.overall_status = 'rejected';
    } else if (form.parameters.some(p => p.status === 'conditional')) {
        form.overall_status = 'conditional';
    } else if (form.parameters.every(p => p.status === 'pass')) {
        form.overall_status = 'approved';
    }
}

// Validation helpers
const getValidationErrors = () => {
    const errors: string[] = [];
    const templates = props.parameterTemplates || [];
    
    form.parameters.forEach((param, index) => {
        const template = templates[index];
        const paramName = param.parameter_name;
        
        // Check if actual value is filled (handle both string and number)
        const actualVal = String(param.actual_value || '').trim();
        if (!actualVal) {
            errors.push(`"${paramName}" requires an actual value`);
        }
        
        // Check if result status is selected (not pending)
        if (param.status === 'pending') {
            errors.push(`"${paramName}" requires a result (Pass/Fail/Conditional)`);
        }
        
        // Check if image is required AND missing (only if template exists and explicitly requires it)
        if (template && template.requires_image === true && !param.image) {
            errors.push(`"${paramName}" requires an image`);
        }
    });
    
    return errors;
};

const canSubmit = computed(() => {
    if (form.parameters.length === 0) return true;
    
    const templates = props.parameterTemplates || [];
    
    // Directly check all parameters for reactivity
    for (let i = 0; i < form.parameters.length; i++) {
        const param = form.parameters[i];
        const template = templates[i];
        
        // Check actual value
        const actualVal = String(param.actual_value || '').trim();
        if (!actualVal) return false;
        
        // Check result status
        if (param.status === 'pending') return false;
        
        // Check image if required
        if (template && template.requires_image === true && !param.image) return false;
    }
    
    return true;
});

function attemptSubmit() {
    console.log('Submit QC clicked');
    
    const errors = getValidationErrors();
    console.log('Validation errors:', errors);
    
    if (errors.length > 0) {
        alert('Please fix the following issues:\n\n• ' + errors.slice(0, 5).join('\n• ') + 
            (errors.length > 5 ? `\n\n...and ${errors.length - 5} more issues` : ''));
        return;
    }
    
    console.log('Submitting form to:', `/qc/workorder/${props.workOrder.id}`);
    console.log('Form data:', JSON.stringify({
        overall_status: form.overall_status,
        remarks: form.remarks,
        parameters_count: form.parameters.length
    }));
    
    form.post(`/qc/workorder/${props.workOrder.id}`, {
        preserveScroll: true,
        onStart: () => {
            console.log('Form submission started');
        },
        onSuccess: () => {
            console.log('QC submitted successfully');
            resultModalType.value = 'success';
            resultModalMessage.value = 'QC Check submitted successfully! Work order status has been updated.';
            showResultModal.value = true;
        },
        onError: (errors) => {
            console.error('QC submission errors:', errors);
            resultModalType.value = 'error';
            resultModalMessage.value = 'Error submitting QC: ' + (Object.values(errors).flat().join(', ') || 'Unknown error');
            showResultModal.value = true;
        },
        onFinish: () => {
            console.log('Form submission finished');
        }
    });
}

function closeResultModal() {
    showResultModal.value = false;
    if (resultModalType.value === 'success') {
        // Redirect to QC pending page on success
        window.location.href = '/qc/pending';
    }
}
</script>

<template>
    <Head :title="`QC Check - ${workOrder.wo_number}`" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-start gap-3 w-full">
                <Link href="/workorders" class="text-gray-400 hover:text-gray-600 mt-1 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div class="min-w-0 flex-1">
                    <h1 class="text-base md:text-lg font-semibold text-gray-800 leading-tight break-words">
                        QC Check: <span class="block md:inline text-gray-600">{{ workOrder.invoice_number || workOrder.wo_number }}</span>
                    </h1>
                    <p class="text-gray-400 text-xs mt-0.5 truncate">{{ workOrder.brand.name }} / {{ workOrder.category.name }}</p>
                </div>
            </div>
        </template>

        <!-- Work Order Details - Full Width -->
        <div class="content-card p-4 mb-4">
            <div class="flex flex-wrap items-center gap-6">
                <div class="flex items-center gap-2">
                    <span class="text-gray-400 text-sm">Invoice:</span>
                    <span class="font-bold text-gray-800">{{ workOrder.invoice_number || '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400 text-sm">WO:</span>
                    <span class="font-medium">{{ workOrder.wo_number || '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400 text-sm">PO:</span>
                    <span>{{ workOrder.po_number || '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400 text-sm">Customer:</span>
                    <span>{{ workOrder.customer_name || '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-400 text-sm">Quantity:</span>
                    <span class="font-medium">{{ workOrder.quantity }} {{ workOrder.unit }}</span>
                </div>
                <div class="ml-auto flex gap-3 text-sm">
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">✓ {{ passCount }} Pass</span>
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">✗ {{ failCount }} Fail</span>
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full">⏳ {{ pendingCount }} Pending</span>
                </div>
            </div>
        </div>

        <form @submit.prevent="attemptSubmit">
            <!-- QC Parameters Table (Desktop) -->
            <div class="hidden md:block content-card overflow-hidden mb-4">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase w-8">#</th>
                            <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Parameter</th>
                            <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Expected</th>
                            <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase w-48">Actual Value</th>
                            <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase w-40">Result</th>
                            <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase w-16">📷</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="(param, index) in form.parameters" :key="index" class="hover:bg-gray-50">
                            <td class="py-3 px-4 text-gray-400">{{ index + 1 }}</td>
                            <td class="py-3 px-4">
                                <p class="font-medium text-gray-800">{{ param.parameter_name }}</p>
                                <p v-if="parameterTemplates[index].is_mandatory" class="text-red-500 text-xs">Required</p>
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-sm">
                                {{ param.expected_value || 'N/A' }}
                                <span v-if="parameterTemplates[index].unit" class="text-gray-400">({{ parameterTemplates[index].unit }})</span>
                            </td>
                            <td class="py-3 px-4">
                                <!-- Number input -->
                                <input v-if="parameterTemplates[index]?.type === 'number'" 
                                    v-model="param.actual_value" 
                                    type="number" 
                                    :class="[
                                        'w-full text-sm py-1.5 px-3 border rounded-lg transition-colors',
                                        !param.actual_value ? 'border-red-300 bg-red-50' : 'border-green-300 bg-green-50'
                                    ]"
                                    :placeholder="param.parameter_name" />
                                
                                <!-- Boolean -->
                                <div v-else-if="parameterTemplates[index].type === 'boolean'" class="flex gap-3">
                                    <label class="flex items-center gap-1 text-sm">
                                        <input type="radio" v-model="param.actual_value" value="Yes" class="text-teal-600" /> Yes
                                    </label>
                                    <label class="flex items-center gap-1 text-sm">
                                        <input type="radio" v-model="param.actual_value" value="No" class="text-teal-600" /> No
                                    </label>
                                </div>
                                
                                <!-- Select -->
                                <select v-else-if="parameterTemplates[index]?.type === 'select'" 
                                    v-model="param.actual_value" 
                                    :class="[
                                        'w-full text-sm py-1.5 px-3 border rounded-lg transition-colors',
                                        !param.actual_value ? 'border-red-300 bg-red-50' : 'border-green-300 bg-green-50'
                                    ]">
                                    <option value="">Select...</option>
                                    <option v-for="opt in parameterTemplates[index]?.options" :key="opt" :value="opt">{{ opt }}</option>
                                </select>
                                
                                <!-- Text default -->
                                <input v-else 
                                    v-model="param.actual_value" 
                                    type="text" 
                                    :class="[
                                        'w-full text-sm py-1.5 px-3 border rounded-lg transition-colors',
                                        !param.actual_value ? 'border-red-300 bg-red-50' : 'border-green-300 bg-green-50'
                                    ]" 
                                    :placeholder="param.parameter_name" />
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex gap-1 justify-center">
                                    <button type="button" @click="setStatus(index, 'pass')" 
                                        :class="['px-2 py-1 rounded text-xs font-medium transition-all', param.status === 'pass' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-green-100']">
                                        ✓
                                    </button>
                                    <button type="button" @click="setStatus(index, 'fail')" 
                                        :class="['px-2 py-1 rounded text-xs font-medium transition-all', param.status === 'fail' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-red-100']">
                                        ✗
                                    </button>
                                    <button type="button" @click="setStatus(index, 'conditional')" 
                                        :class="['px-2 py-1 rounded text-xs font-medium transition-all', param.status === 'conditional' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-yellow-100']">
                                        ⚠
                                    </button>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div v-if="param.image" class="relative inline-block">
                                    <img :src="param.image" class="w-8 h-8 rounded object-cover" />
                                    <button type="button" @click="param.image = ''" class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 text-xs">×</button>
                                </div>
                                <button v-else-if="parameterTemplates[index].requires_image" type="button" @click="openCamera(index)" class="text-teal-600 text-sm">
                                    📷
                                </button>
                                <span v-else class="text-gray-300">-</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- QC Parameters Cards (Mobile) -->
            <div class="md:hidden space-y-4 mb-6">
                <div v-for="(param, index) in form.parameters" :key="index" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <!-- Header: Name & Result Badge -->
                    <div class="flex justify-between items-start mb-3">
                        <div class="pr-2">
                            <span class="text-xs text-gray-400 font-mono">#{{ index + 1 }}</span>
                            <h4 class="font-bold text-gray-800 text-lg leading-tight">{{ param.parameter_name }}</h4>
                             <p v-if="parameterTemplates[index].is_mandatory" class="text-red-500 text-[10px] uppercase font-bold tracking-wider mt-1">Required</p>
                        </div>
                        
                        <!-- Result Badge (Moved to Header) -->
                        <div class="shrink-0">
                            <span v-if="param.status === 'pass'" class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase border border-green-200 block text-center">Pass</span>
                            <span v-else-if="param.status === 'fail'" class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold uppercase border border-red-200 block text-center">Fail</span>
                            <span v-else-if="param.status === 'conditional'" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold uppercase border border-yellow-200 block text-center">Cond.</span>
                            <span v-else class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-bold uppercase border border-gray-200 block text-center">Pending</span>
                        </div>
                    </div>

                    <!-- Prominent Camera/Image Section (Moved to Body, Bigger) -->
                    <div v-if="param.image || parameterTemplates[index].requires_image" class="mb-4">
                        <div v-if="param.image" class="relative group">
                            <img :src="param.image" class="w-full h-48 object-cover rounded-xl border border-gray-200 shadow-sm" />
                            <div class="absolute inset-0 bg-black/40 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <button type="button" @click="param.image = ''" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium shadow-lg hover:bg-red-600 transform hover:scale-105 transition-all">
                                    🗑️ Remove Photo
                                </button>
                            </div>
                            <button type="button" @click="param.image = ''" class="md:hidden absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center shadow-md">×</button>
                        </div>
                        <button v-else type="button" @click="openCamera(index)" class="w-full h-32 bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-gray-400 hover:border-[#1A8CBA] hover:text-[#1A8CBA] hover:bg-blue-50 transition-all gap-2 group">
                            <span class="text-3xl group-hover:scale-110 transition-transform">📷</span>
                            <span class="font-medium text-sm">Tap to Capture Evidence</span>
                        </button>
                    </div>

                    <!-- Expected Value -->
                    <div class="mb-3 p-3 bg-gray-50 rounded-lg border border-gray-100 flex justify-between items-center">
                         <span class="text-gray-500 text-xs uppercase font-bold">Expected Value</span>
                         <span class="font-mono font-medium text-gray-800">{{ param.expected_value || 'N/A' }}</span>
                    </div>

                    <div class="space-y-3">
                        <!-- Input -->
                        <div>
                             <input v-if="parameterTemplates[index]?.type === 'number'" 
                                v-model="param.actual_value" 
                                type="number" 
                                class="input-field w-full text-lg py-3"
                                :placeholder="`Enter actual value`" />
                            
                            <div v-else-if="parameterTemplates[index].type === 'boolean'" class="grid grid-cols-2 gap-3">
                                <label :class="['flex items-center justify-center gap-2 p-3 rounded-xl border-2 cursor-pointer transition-all', param.actual_value === 'Yes' ? 'border-green-500 bg-green-50 text-green-700' : 'border-gray-200 bg-white hover:border-gray-300']">
                                    <input type="radio" v-model="param.actual_value" value="Yes" class="hidden" /> 
                                    <span class="font-bold">Yes</span>
                                </label>
                                <label :class="['flex items-center justify-center gap-2 p-3 rounded-xl border-2 cursor-pointer transition-all', param.actual_value === 'No' ? 'border-red-500 bg-red-50 text-red-700' : 'border-gray-200 bg-white hover:border-gray-300']">
                                    <input type="radio" v-model="param.actual_value" value="No" class="hidden" />
                                    <span class="font-bold">No</span>
                                </label>
                            </div>
                            
                            <select v-else-if="parameterTemplates[index]?.type === 'select'" 
                                v-model="param.actual_value" 
                                class="input-field w-full py-3">
                                <option value="">Select Result...</option>
                                <option v-for="opt in parameterTemplates[index]?.options" :key="opt" :value="opt">{{ opt }}</option>
                            </select>
                            
                            <input v-else 
                                v-model="param.actual_value" 
                                type="text" 
                                class="input-field w-full py-3" 
                                :placeholder="`Enter actual value`" />
                        </div>

                         <!-- Action Buttons -->
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" @click="setStatus(index, 'pass')" 
                                :class="['py-3 rounded-xl font-bold text-sm transition-all flex flex-col items-center justify-center gap-1 shadow-sm', param.status === 'pass' ? 'bg-green-500 text-white ring-2 ring-green-600 ring-offset-1' : 'bg-white border-2 border-gray-100 text-gray-600 hover:bg-green-50 hover:text-green-600 hover:border-green-200']">
                                <span class="text-lg">✓</span>
                                Pass
                            </button>
                            <button type="button" @click="setStatus(index, 'fail')" 
                                :class="['py-3 rounded-xl font-bold text-sm transition-all flex flex-col items-center justify-center gap-1 shadow-sm', param.status === 'fail' ? 'bg-red-500 text-white ring-2 ring-red-600 ring-offset-1' : 'bg-white border-2 border-gray-100 text-gray-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200']">
                                <span class="text-lg">✗</span>
                                Fail
                            </button>
                            <button type="button" @click="setStatus(index, 'conditional')" 
                                :class="['py-3 rounded-xl font-bold text-sm transition-all flex flex-col items-center justify-center gap-1 shadow-sm', param.status === 'conditional' ? 'bg-yellow-500 text-white ring-2 ring-yellow-600 ring-offset-1' : 'bg-white border-2 border-gray-100 text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 hover:border-yellow-200']">
                                <span class="text-lg">⚠</span>
                                Cond.
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overall QC Result -->
            <div class="content-card p-4">
                <div class="flex flex-col md:flex-row md:items-center gap-6">
                    <h4 class="font-bold text-gray-800 md:w-auto w-full">Overall QC Result:</h4>
                    
                    <div class="grid grid-cols-3 md:flex gap-2 w-full md:w-auto">
                        <button type="button" @click="form.overall_status = 'approved'" 
                            :class="['px-2 md:px-4 py-2 rounded-lg font-medium transition-all text-sm md:text-base flex items-center justify-center gap-1', form.overall_status === 'approved' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600']">
                            <span class="md:hidden">✓</span>
                            <span class="hidden md:inline">✓ Approved</span>
                            <span class="md:hidden">Approve</span>
                        </button>
                        <button type="button" @click="form.overall_status = 'conditional'" 
                            :class="['px-2 md:px-4 py-2 rounded-lg font-medium transition-all text-sm md:text-base flex items-center justify-center gap-1', form.overall_status === 'conditional' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600']">
                            <span class="md:hidden">⚠</span>
                            <span class="hidden md:inline">⚠ Conditional</span>
                            <span class="md:hidden">Cond.</span>
                        </button>
                        <button type="button" @click="form.overall_status = 'rejected'" 
                            :class="['px-2 md:px-4 py-2 rounded-lg font-medium transition-all text-sm md:text-base flex items-center justify-center gap-1', form.overall_status === 'rejected' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600']">
                            <span class="md:hidden">✗</span>
                            <span class="hidden md:inline">✗ Rejected</span>
                            <span class="md:hidden">Reject</span>
                        </button>
                    </div>

                    <input v-model="form.remarks" type="text" class="input-field w-full md:flex-1" placeholder="Overall remarks (optional)" />
                    
                    <button 
                        type="submit" 
                        :disabled="form.processing || !canSubmit" 
                        :class="[
                            'w-full md:w-auto px-6 py-2.5 rounded-xl font-medium transition-all shadow-lg',
                            canSubmit && !form.processing
                                ? 'bg-[#1A8CBA] text-white hover:bg-[#147099] shadow-[#1A8CBA]/30' 
                                : 'bg-gray-300 text-gray-500 cursor-not-allowed'
                        ]"
                    >
                        {{ form.processing ? 'Submitting...' : 'Submit QC' }}
                    </button>
                    
                    <!-- Visual Warning if validation fails -->
                    <span v-if="!canSubmit" class="text-xs text-red-500 font-medium whitespace-nowrap text-center md:text-left block md:inline">
                        {{ pendingCount > 0 ? `${pendingCount} checks remaining` : 'Fill all required fields' }}
                    </span>
                </div>
            </div>
        </form>

        <!-- Camera Modal -->
        <CameraCapture v-if="showCamera" @capture="handleCapture" @close="showCamera = false" />

        <!-- Result Modal (Success/Error Popup) -->
        <Teleport to="body">
            <div v-if="showResultModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" @click.self="closeResultModal">
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden animate-popup">
                    <!-- Header -->
                    <div :class="[
                        'px-6 py-4 text-white',
                        resultModalType === 'success' ? 'bg-gradient-to-r from-green-500 to-emerald-500' : 'bg-gradient-to-r from-red-500 to-rose-500'
                    ]">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                                <svg v-if="resultModalType === 'success'" class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <svg v-else class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold">{{ resultModalType === 'success' ? 'Success!' : 'Error' }}</h3>
                        </div>
                    </div>
                    <!-- Body -->
                    <div class="px-6 py-5">
                        <p class="text-gray-600">{{ resultModalMessage }}</p>
                    </div>
                    <!-- Footer -->
                    <div class="px-6 py-4 bg-gray-50 flex justify-end">
                        <button 
                            @click="closeResultModal" 
                            :class="[
                                'px-6 py-2.5 rounded-xl font-medium transition-all',
                                resultModalType === 'success' 
                                    ? 'bg-green-500 text-white hover:bg-green-600' 
                                    : 'bg-gray-500 text-white hover:bg-gray-600'
                            ]"
                        >
                            {{ resultModalType === 'success' ? 'Go to QC List' : 'Try Again' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AuthenticatedLayout>
</template>

<style scoped>
@keyframes popup {
    0% { transform: scale(0.9); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
.animate-popup {
    animation: popup 0.2s ease-out;
}
</style>
