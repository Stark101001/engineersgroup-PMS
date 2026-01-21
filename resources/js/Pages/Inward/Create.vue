<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps<{
    suppliers: Array<{ id: number; name: string; code: string }>;
    materials: Array<{ id: number; code: string; name: string; unit: string }>;
    grnNumber: string;
}>();

interface GrnItem {
    material_id: number | null;
    expected_qty: number;
    received_qty: number;
}

const form = ref({
    supplier_id: null as number | null,
    receipt_date: new Date().toISOString().split('T')[0],
    po_reference: '',
    challan_number: '',
    vehicle_number: '',
    remarks: '',
});

const items = ref<GrnItem[]>([{ material_id: null, expected_qty: 0, received_qty: 0 }]);
const isSubmitting = ref(false);

function addItem() {
    items.value.push({ material_id: null, expected_qty: 0, received_qty: 0 });
}

function removeItem(index: number) {
    if (items.value.length > 1) items.value.splice(index, 1);
}

function getMaterialUnit(id: number | null) {
    return props.materials.find(m => m.id === id)?.unit || 'units';
}

const isValid = computed(() => form.value.supplier_id && items.value.every(i => i.material_id && i.received_qty > 0));

function submitGrn() {
    if (isSubmitting.value || !isValid.value) return;
    isSubmitting.value = true;
    router.post('/inward', { ...form.value, items: items.value }, {
        onFinish: () => { isSubmitting.value = false; }
    });
}
</script>

<template>
    <Head title="Create GRN" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between w-full">
                <h1 class="text-lg font-semibold text-gray-800">New GRN</h1>
                <span class="badge badge-info">{{ grnNumber }}</span>
            </div>
        </template>

        <div class="max-w-4xl mx-auto">
            <!-- Receipt Details -->
            <div class="content-card p-5 mb-5">
                <h3 class="font-bold text-gray-800 mb-4">Receipt Details</h3>
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Supplier *</label>
                        <select v-model="form.supplier_id" class="input-field">
                            <option :value="null">Select Supplier</option>
                            <option v-for="sup in suppliers" :key="sup.id" :value="sup.id">{{ sup.name }} ({{ sup.code }})</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Receipt Date *</label>
                        <input v-model="form.receipt_date" type="date" class="input-field" />
                    </div>
                </div>
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">PO Reference</label>
                        <input v-model="form.po_reference" type="text" class="input-field" placeholder="PO-2024-001" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Challan Number</label>
                        <input v-model="form.challan_number" type="text" class="input-field" placeholder="CH-12345" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Vehicle Number</label>
                        <input v-model="form.vehicle_number" type="text" class="input-field" placeholder="MH-01-AB-1234" />
                    </div>
                </div>
            </div>

            <!-- Materials -->
            <div class="content-card p-5 mb-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800">Materials Received</h3>
                    <button @click="addItem" class="btn-secondary text-sm">+ Add Item</button>
                </div>
                <div class="space-y-4">
                    <div v-for="(item, index) in items" :key="index" class="p-4 bg-gray-50 rounded-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-gray-400 text-sm">Item #{{ index + 1 }}</span>
                            <button v-if="items.length > 1" @click="removeItem(index)" class="text-red-400 text-sm hover:text-red-600">✕ Remove</button>
                        </div>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm text-gray-500 mb-1">Material *</label>
                                <select v-model="item.material_id" class="input-field">
                                    <option :value="null">Select</option>
                                    <option v-for="mat in materials" :key="mat.id" :value="mat.id">{{ mat.code }} - {{ mat.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-500 mb-1">Expected Qty</label>
                                <input v-model.number="item.expected_qty" type="number" step="0.001" class="input-field" />
                            </div>
                            <div>
                                <label class="block text-sm text-gray-500 mb-1">Received Qty * ({{ getMaterialUnit(item.material_id) }})</label>
                                <input v-model.number="item.received_qty" type="number" step="0.001" class="input-field" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Remarks -->
            <div class="content-card p-5 mb-5">
                <label class="block text-sm text-gray-500 mb-1">Remarks</label>
                <textarea v-model="form.remarks" class="input-field" rows="2" placeholder="Additional notes..."></textarea>
            </div>

            <button @click="submitGrn" :disabled="!isValid || isSubmitting" class="btn-primary w-full py-4 text-base disabled:opacity-50">
                {{ isSubmitting ? 'Creating...' : '📥 Create GRN' }}
            </button>
        </div>
    </AuthenticatedLayout>
</template>
