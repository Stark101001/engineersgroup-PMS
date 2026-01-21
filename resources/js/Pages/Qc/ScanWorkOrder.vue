<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import OcrScanner from '@/Components/OcrScanner.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps<{
    brands: Array<{ id: number; name: string }>;
    categories: Array<{ id: number; name: string; brand_id: number }>;
}>();

const showScanner = ref(true);
const extractedData = ref<{ text: string; fields: Record<string, string> } | null>(null);

const form = useForm({
    invoice_number: '',
    po_number: '',
    brand_id: '' as string | number,
    category_id: '' as string | number,
    customer_name: '',
    quantity: '',
    unit: 'pcs',
    order_date: new Date().toISOString().split('T')[0],
    ocr_image: '',
    ocr_raw_text: '',
});

// Filter categories based on selected brand
const filteredCategories = ref<typeof props.categories>([]);

watch(() => form.brand_id, (newBrandId) => {
    filteredCategories.value = props.categories.filter(c => c.brand_id == newBrandId);
    form.category_id = ''; // Reset category
});

function onExtracted(data: { text: string; fields: Record<string, string> }) {
    extractedData.value = data;
    showScanner.value = false;
    
    // Auto-fill form from extracted data
    if (data.fields.po_number) form.po_number = data.fields.po_number;
    if (data.fields.work_order) form.invoice_number = data.fields.work_order; // Map extracted WO/Inv to Invoice Number field
    if (data.fields.quantity) form.quantity = data.fields.quantity.replace(/,/g, '');
    if (data.fields.date) form.order_date = new Date(data.fields.date).toISOString().split('T')[0];
    if (data.fields.supplier) form.customer_name = data.fields.supplier;
    
    form.ocr_raw_text = data.text;
    // Note: Image handling would need to be passed from OcrScanner if we want to save the base64
}

function processQc() {
    form.post('/qc/scan/store', {
        onSuccess: () => {
             // Redirect handled largely by backend, but we can show toast here
        },
        onError: (errors) => {
            console.error('QC Creation Error:', errors);
            alert('Failed to create QC Record. Please check fields.');
        }
    });
}
</script>

<template>
    <Head title="New QC Entry" />
    
    <!-- OCR Scanner Modal -->
    <OcrScanner v-if="showScanner" @extracted="onExtracted" @close="showScanner = false" />
    
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-lg font-semibold text-gray-800">New QC Entry</h1>
                <button @click="showScanner = true" class="text-sm text-[#1A8CBA] hover:underline">
                    📷 Rescan Document
                </button>
            </div>
        </template>

        <div class="max-w-xl mx-auto py-6">
            <div class="content-card p-6">
                <form @submit.prevent="processQc" class="space-y-4">
                    
                    <!-- Invoice / WO / PO Group -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Invoice Number <span class="text-red-500">*</span></label>
                            <input v-model="form.invoice_number" type="text" class="input-field" placeholder="INV-2023-001" required />
                            <p v-if="form.errors.invoice_number" class="text-red-500 text-xs mt-1">{{ form.errors.invoice_number }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">PO Number</label>
                            <input v-model="form.po_number" type="text" class="input-field" placeholder="PO-XYZ" />
                        </div>
                    </div>

                    <!-- Brand & Category -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Brand <span class="text-red-500">*</span></label>
                            <select v-model="form.brand_id" class="input-field" required>
                                <option value="" disabled>Select Brand...</option>
                                <option v-for="brand in brands" :key="brand.id" :value="brand.id">{{ brand.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                            <select v-model="form.category_id" class="input-field" :disabled="!form.brand_id" required>
                                <option value="" disabled>Select Category...</option>
                                <option v-for="cat in filteredCategories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <p v-if="!form.brand_id" class="text-xs text-gray-400 mt-1">Select Brand first</p>
                        </div>
                    </div>

                    <!-- Customer & Quantity -->
                     <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name</label>
                            <input v-model="form.customer_name" type="text" class="input-field" placeholder="Client Name" />
                        </div>
                         <div class="grid grid-cols-2 gap-2">
                             <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                                <input v-model="form.quantity" type="number" class="input-field" placeholder="100" required />
                             </div>
                             <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                                <input v-model="form.unit" type="text" class="input-field" placeholder="pcs" />
                             </div>
                        </div>
                    </div>
                    
                    <div>
                         <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                         <input v-model="form.order_date" type="date" class="input-field" />
                    </div>

                    <div class="pt-4 flex gap-3">
                         <button type="button" @click="showScanner = true" class="btn-secondary flex-1">
                            Scan Again
                        </button>
                        <button type="submit" :disabled="form.processing" class="btn-primary flex-1">
                            {{ form.processing ? 'Creating Record...' : 'Process & Start QCChecks' }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
