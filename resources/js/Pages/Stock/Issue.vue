<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps<{
    materials: Array<{ id: number; code: string; name: string; unit: string; stock_balance: Array<{ quantity: number }>; }>;
}>();

const form = ref({ material_id: null as number | null, quantity: 0, purpose: '', remarks: '' });
const isSubmitting = ref(false);

const selectedMaterial = computed(() => props.materials.find(m => m.id === form.value.material_id));
const availableStock = computed(() => selectedMaterial.value?.stock_balance?.reduce((sum, b) => sum + b.quantity, 0) || 0);
const isValid = computed(() => form.value.material_id && form.value.quantity > 0 && form.value.quantity <= availableStock.value && form.value.purpose);

function submitIssue() {
    if (isSubmitting.value || !isValid.value) return;
    isSubmitting.value = true;
    router.post('/stock/issue', form.value, { onFinish: () => { isSubmitting.value = false; } });
}
</script>

<template>
    <Head title="Issue Stock" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link href="/stock" class="text-gray-400 hover:text-gray-600">← Back</Link>
                <h1 class="text-lg font-semibold text-gray-800">Issue Stock</h1>
            </div>
        </template>

        <div class="max-w-2xl mx-auto">
            <div class="content-card p-6">
                <!-- Material Selection -->
                <div class="mb-5">
                    <label class="block text-sm text-gray-500 mb-1">Select Material *</label>
                    <select v-model="form.material_id" class="input-field">
                        <option :value="null">Choose material...</option>
                        <option v-for="mat in materials" :key="mat.id" :value="mat.id">{{ mat.code }} - {{ mat.name }}</option>
                    </select>
                </div>

                <!-- Stock Info -->
                <div v-if="selectedMaterial" class="p-4 bg-gradient-to-r from-[#1A8CBA]/10 to-[#1A8CBA]/5 rounded-xl mb-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-bold text-gray-800">{{ selectedMaterial.name }}</p>
                            <p class="text-gray-500 text-sm">Available Stock</p>
                        </div>
                        <p class="text-3xl font-bold text-[#1A8CBA]">{{ availableStock }} <span class="text-sm text-gray-400">{{ selectedMaterial.unit }}</span></p>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="mb-5">
                    <label class="block text-sm text-gray-500 mb-1">Issue Quantity *</label>
                    <input v-model.number="form.quantity" type="number" step="0.001" :max="availableStock" class="input-field" placeholder="Enter quantity" />
                    <p v-if="form.quantity > availableStock" class="text-red-500 text-sm mt-1">⚠️ Exceeds available stock</p>
                </div>

                <!-- Purpose -->
                <div class="mb-5">
                    <label class="block text-sm text-gray-500 mb-1">Purpose *</label>
                    <select v-model="form.purpose" class="input-field">
                        <option value="">Select purpose...</option>
                        <option value="Production">Production</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="R&D">R&D</option>
                        <option value="Sample">Sample</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Remarks -->
                <div class="mb-6">
                    <label class="block text-sm text-gray-500 mb-1">Remarks</label>
                    <textarea v-model="form.remarks" class="input-field" rows="2" placeholder="Additional notes..."></textarea>
                </div>

                <button @click="submitIssue" :disabled="!isValid || isSubmitting" class="btn-accent w-full py-4 text-base disabled:opacity-50">
                    {{ isSubmitting ? 'Processing...' : '📤 Issue Stock' }}
                </button>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
