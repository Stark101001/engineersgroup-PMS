<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Parameter {
    id: number;
    name: string;
    code: string;
    type: string;
    unit: string;
    expected_value: string;
    min_value: string;
    max_value: string;
    options: string[];
    is_mandatory: boolean;
    requires_image: boolean;
    is_active: boolean;
    sort_order: number;
}

const props = defineProps<{
    category: { id: number; name: string; code: string; brand: { name: string } };
    parameters: Parameter[];
}>();

const showModal = ref(false);
const editingParam = ref<Parameter | null>(null);

const form = useForm({
    name: '',
    code: '',
    type: 'text',
    unit: '',
    expected_value: '',
    min_value: '',
    max_value: '',
    options: [] as string[],
    is_mandatory: true,
    requires_image: false,
    is_active: true,
});

const optionsText = ref('');

function openCreate() {
    editingParam.value = null;
    form.reset();
    optionsText.value = '';
    showModal.value = true;
}

function openEdit(param: Parameter) {
    editingParam.value = param;
    form.name = param.name;
    form.code = param.code;
    form.type = param.type;
    form.unit = param.unit || '';
    form.expected_value = param.expected_value || '';
    form.min_value = param.min_value || '';
    form.max_value = param.max_value || '';
    form.options = param.options || [];
    form.is_mandatory = param.is_mandatory;
    form.requires_image = param.requires_image;
    form.is_active = param.is_active;
    optionsText.value = (param.options || []).join('\n');
    showModal.value = true;
}

function submit() {
    form.options = optionsText.value.split('\n').map(o => o.trim()).filter(Boolean);
    
    if (editingParam.value) {
        form.put(`/admin/parameters/${editingParam.value.id}`, {
            onSuccess: () => { showModal.value = false; form.reset(); }
        });
    } else {
        form.post(`/admin/categories/${props.category.id}/parameters`, {
            onSuccess: () => { showModal.value = false; form.reset(); }
        });
    }
}

function deleteParam(param: Parameter) {
    if (confirm(`Delete parameter "${param.name}"?`)) {
        router.delete(`/admin/parameters/${param.id}`);
    }
}

const typeLabels: Record<string, string> = {
    text: '📝 Text',
    number: '🔢 Number',
    boolean: '✓ Yes/No',
    select: '📋 Dropdown',
    image: '📷 Image',
};
</script>

<template>
    <Head :title="`Parameters - ${category.name}`" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center gap-3">
                    <Link href="/admin/categories" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-800">{{ category.name }} - QC Parameters</h1>
                        <p class="text-gray-400 text-xs">{{ category.brand.name }}</p>
                    </div>
                </div>
                <button @click="openCreate" class="btn-primary text-sm">+ Add Parameter</button>
            </div>
        </template>

        <!-- Parameters Table -->
        <div class="content-card overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Parameter</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Expected</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Image?</th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="text-right py-3 px-4 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="param in parameters" :key="param.id" class="hover:bg-gray-50">
                        <td class="py-3 px-4 text-gray-400 text-sm">{{ param.sort_order }}</td>
                        <td class="py-3 px-4">
                            <p class="font-medium text-gray-800">{{ param.name }}</p>
                            <p class="text-gray-400 text-xs">{{ param.code }}{{ param.unit ? ` (${param.unit})` : '' }}</p>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ typeLabels[param.type] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">
                            <span v-if="param.expected_value">{{ param.expected_value }}</span>
                            <span v-else-if="param.min_value || param.max_value" class="text-xs">
                                {{ param.min_value || '0' }} - {{ param.max_value || '∞' }}
                            </span>
                            <span v-else class="text-gray-300">-</span>
                        </td>
                        <td class="py-3 px-4">
                            <span v-if="param.requires_image" class="text-green-600">📷 Yes</span>
                            <span v-else class="text-gray-300">-</span>
                        </td>
                        <td class="py-3 px-4">
                            <span :class="['px-2 py-1 rounded text-xs', param.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">
                                {{ param.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <button @click="openEdit(param)" class="text-gray-400 hover:text-gray-600 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                            <button @click="deleteParam(param)" class="text-red-400 hover:text-red-600 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div v-if="!parameters.length" class="content-card p-12 text-center">
            <div class="text-5xl mb-4">📋</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">No Parameters Yet</h3>
            <p class="text-gray-500 mb-4">Add QC parameters for this category</p>
            <button @click="openCreate" class="btn-primary">+ Add First Parameter</button>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" @click.self="showModal = false">
            <div class="bg-white rounded-2xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
                <h2 class="text-lg font-bold text-gray-800 mb-4">
                    {{ editingParam ? 'Edit Parameter' : 'Add Parameter' }}
                </h2>
                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Name *</label>
                            <input v-model="form.name" type="text" class="input-field" placeholder="Weight" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Code *</label>
                            <input v-model="form.code" type="text" class="input-field" placeholder="weight" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Type *</label>
                            <select v-model="form.type" class="input-field">
                                <option value="text">Text</option>
                                <option value="number">Number</option>
                                <option value="boolean">Yes/No</option>
                                <option value="select">Dropdown</option>
                                <option value="image">Image Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Unit</label>
                            <input v-model="form.unit" type="text" class="input-field" placeholder="kg, mm, gsm" />
                        </div>
                    </div>
                    <div v-if="form.type === 'number'" class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Expected</label>
                            <input v-model="form.expected_value" type="text" class="input-field" placeholder="75-100" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Min</label>
                            <input v-model="form.min_value" type="text" class="input-field" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Max</label>
                            <input v-model="form.max_value" type="text" class="input-field" />
                        </div>
                    </div>
                    <div v-if="form.type === 'select'">
                        <label class="block text-sm text-gray-500 mb-1">Options (one per line)</label>
                        <textarea v-model="optionsText" class="input-field" rows="3" placeholder="Excellent\nGood\nPoor"></textarea>
                    </div>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" v-model="form.is_mandatory" class="rounded" />
                            <span class="text-sm text-gray-600">Mandatory</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" v-model="form.requires_image" class="rounded" />
                            <span class="text-sm text-gray-600">Requires Image</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" v-model="form.is_active" class="rounded" />
                            <span class="text-sm text-gray-600">Active</span>
                        </label>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancel</button>
                        <button type="submit" :disabled="form.processing" class="btn-primary flex-1">
                            {{ form.processing ? 'Saving...' : 'Save' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
