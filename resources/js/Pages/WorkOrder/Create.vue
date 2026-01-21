<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import OcrScanner from '@/Components/OcrScanner.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface Brand {
    id: number;
    name: string;
}

interface Plant {
    id: number;
    name: string;
    brand_id: number;
}

interface Category {
    id: number;
    name: string;
    brand_id: number;
}

const props = defineProps<{
    brands: Brand[];
    plants: Plant[];
    categories: Category[];
}>();

const showOcrScanner = ref(false);
const filteredPlants = ref<Plant[]>([]);
const filteredCategories = ref<Category[]>([]);

const form = useForm({
    wo_number: '',
    po_number: '',
    invoice_number: '',
    brand_id: '',
    plant_id: '',
    category_id: '',
    customer_name: '',
    quantity: 1,
    unit: 'pcs',
    order_date: '',
    delivery_date: '',
    remarks: '',
    ocr_image: '',
});

// Filter plants and categories when brand changes
// Filter categories when brand changes (Plants are now global)
watch(() => form.brand_id, (brandId) => {
    if (brandId) {
        // filteredPlants.value = props.plants.filter(p => p.brand_id === Number(brandId)); // Plants are global now
        filteredCategories.value = props.categories.filter(c => c.brand_id === Number(brandId));
        // form.plant_id = ''; // Don't reset plant
        form.category_id = '';
    } else {
        // filteredPlants.value = [];
        filteredCategories.value = [];
    }
});

function handleOcrExtracted(data: { text: string; fields: Record<string, string> }) {
    // Auto-fill form fields from OCR
    if (data.fields.work_order) form.wo_number = data.fields.work_order;
    if (data.fields.po_number) form.po_number = data.fields.po_number;
    if (data.fields.quantity) form.quantity = parseInt(data.fields.quantity) || 1;
    if (data.fields.date) form.order_date = data.fields.date;
    if (data.fields.product_name) form.remarks = `Product: ${data.fields.product_name}`;
    
    showOcrScanner.value = false;
}

function submit() {
    form.post('/workorders', {
        onSuccess: () => {
            router.visit('/workorders');
        }
    });
}

function generateInvNumber() {
    const date = new Date();
    const prefix = 'INV';
    const dateStr = `${date.getFullYear()}${String(date.getMonth() + 1).padStart(2, '0')}${String(date.getDate()).padStart(2, '0')}`;
    const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    form.invoice_number = `${prefix}-${dateStr}-${random}`;
}
</script>

<template>
    <Head title="Add Invoice for QC" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link href="/workorders" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <h1 class="text-lg font-semibold text-gray-800">Add Invoice / Shipment for QC</h1>
            </div>
        </template>

        <div class="max-w-3xl">
            <!-- Quick Actions -->
            <div class="flex gap-3 mb-6">
                <button @click="showOcrScanner = true" class="btn-accent flex items-center gap-2">
                    📷 Scan Document (OCR)
                </button>
                <button @click="generateInvNumber" class="btn-secondary flex items-center gap-2">
                    🔢 Generate Invoice #
                </button>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="content-card p-6 space-y-6">
                <!-- Invoice/WO/PO Numbers -->
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Invoice # *</label>
                        <input v-model="form.invoice_number" type="text" class="input-field" placeholder="INV-20241216-001" required />
                        <p v-if="form.errors.invoice_number" class="text-red-500 text-xs mt-1">{{ form.errors.invoice_number }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">PO Number</label>
                        <input v-model="form.po_number" type="text" class="input-field" placeholder="PO-12345" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Work Order # (from Tally)</label>
                        <input v-model="form.wo_number" type="text" class="input-field" placeholder="WO-12345" />
                    </div>
                </div>

                <!-- Brand/Plant/Category -->
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Brand *</label>
                        <select v-model="form.brand_id" class="input-field" required>
                            <option value="">Select Brand</option>
                            <option v-for="brand in brands" :key="brand.id" :value="brand.id">{{ brand.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Plant *</label>
                        <select v-model="form.plant_id" class="input-field" required>
                            <option value="">Select Plant</option>
                            <option v-for="plant in plants" :key="plant.id" :value="plant.id">{{ plant.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Product Category *</label>
                        <select v-model="form.category_id" class="input-field" required :disabled="!form.brand_id">
                            <option value="">Select Category</option>
                            <option v-for="cat in filteredCategories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                    </div>
                </div>

                <!-- Customer & Quantity -->
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Customer Name</label>
                        <input v-model="form.customer_name" type="text" class="input-field" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Quantity *</label>
                        <input v-model="form.quantity" type="number" min="1" class="input-field" required />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Unit</label>
                        <select v-model="form.unit" class="input-field">
                            <option value="pcs">Pieces</option>
                            <option value="kg">Kilograms</option>
                            <option value="rolls">Rolls</option>
                            <option value="boxes">Boxes</option>
                            <option value="liters">Liters</option>
                        </select>
                    </div>
                </div>

                <!-- Dates -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Order Date</label>
                        <input v-model="form.order_date" type="date" class="input-field" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Delivery Date</label>
                        <input v-model="form.delivery_date" type="date" class="input-field" />
                    </div>
                </div>

                <!-- Remarks -->
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Remarks</label>
                    <textarea v-model="form.remarks" class="input-field" rows="2"></textarea>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 pt-4">
                    <Link href="/workorders" class="btn-secondary flex-1 text-center">Cancel</Link>
                    <button type="submit" :disabled="form.processing" class="btn-primary flex-1">
                        {{ form.processing ? 'Saving...' : 'Add Invoice for QC' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- OCR Scanner Modal -->
        <OcrScanner 
            v-if="showOcrScanner" 
            @extracted="handleOcrExtracted" 
            @close="showOcrScanner = false" 
        />
    </AuthenticatedLayout>
</template>
