<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

interface Category {
    id: number;
    name: string;
    code: string;
    description: string;
    is_active: boolean;
    brand: { id: number; name: string };
    parameter_templates_count: number;
}

const props = defineProps<{
    categories: Category[];
    brands: Array<{ id: number; name: string }>;
}>();

const showModal = ref(false);
const editingCategory = ref<Category | null>(null);
const viewMode = ref<'grid' | 'table'>('table'); // Default to Table

// Filter & Sort State
const searchQuery = ref('');
const statusFilter = ref('all');
const brandFilter = ref('');
const sortColumn = ref('name');
const sortDirection = ref<'asc' | 'desc'>('asc');

// Computed Data
const filteredCategories = computed(() => {
    let result = props.categories || [];
    
    // Search
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(c => 
            c.name.toLowerCase().includes(query) ||
            c.code.toLowerCase().includes(query) ||
            c.brand.name.toLowerCase().includes(query)
        );
    }
    
    // Status Filter
    if (statusFilter.value !== 'all') {
        const isActive = statusFilter.value === 'active';
        result = result.filter(c => c.is_active === isActive);
    }
    
    // Brand Filter
    if (brandFilter.value) {
        result = result.filter(c => c.brand.id.toString() === brandFilter.value);
    }

    // Sort
    result = [...result].sort((a, b) => {
        let aVal: any = a[sortColumn.value as keyof Category];
        let bVal: any = b[sortColumn.value as keyof Category];
        
        // Handle nested properties access for sorting
        if (sortColumn.value === 'brand') {
            aVal = a.brand.name;
            bVal = b.brand.name;
        }

        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();

        if (sortDirection.value === 'asc') {
            return (aVal > bVal) ? 1 : -1;
        } else {
            return (aVal < bVal) ? 1 : -1;
        }
    });

    return result;
});

function toggleSort(column: string) {
    if (sortColumn.value === column) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortColumn.value = column;
        sortDirection.value = 'asc';
    }
}

function getSortIcon(column: string) {
    if (sortColumn.value !== column) return '↕';
    return sortDirection.value === 'asc' ? '↑' : '↓';
}

const form = useForm({
    brand_id: '',
    name: '',
    code: '',
    description: '',
    is_active: true,
});

function openCreate() {
    editingCategory.value = null;
    form.reset();
    showModal.value = true;
}

function openEdit(category: Category) {
    editingCategory.value = category;
    form.brand_id = String(category.brand.id);
    form.name = category.name;
    form.code = category.code;
    form.description = category.description || '';
    form.is_active = category.is_active;
    showModal.value = true;
}

function submit() {
    if (editingCategory.value) {
        form.put(`/admin/categories/${editingCategory.value.id}`, {
            onSuccess: () => { showModal.value = false; form.reset(); }
        });
    } else {
        form.post('/admin/categories', {
            onSuccess: () => { showModal.value = false; form.reset(); }
        });
    }
}

function deleteCategory(category: Category) {
    if (confirm(`Delete "${category.name}"? This will also delete all its QC parameters.`)) {
        router.delete(`/admin/categories/${category.id}`);
    }
}
</script>

<template>
    <Head title="Product Categories" />
    <AuthenticatedLayout>
<template #header>
            <div class="flex items-center gap-3">
                <Link href="/admin/qc-setup" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <h1 class="text-lg font-semibold text-gray-800">Product Categories</h1>
            </div>
        </template>

        <!-- Actions Bar -->
        <div class="flex flex-wrap items-center justify-between mb-4 gap-4">
            <div class="flex items-center gap-3">
                <button @click="openCreate" class="btn-primary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Category
                </button>
                <a href="/admin/bulk/export/parameters" class="btn-secondary text-xs flex items-center gap-2" title="Export">
                    <span>📥</span> Export
                </a>
                <Link href="/admin/bulk" class="btn-secondary text-xs flex items-center gap-2" title="Import">
                    <span>📤</span> Import
                </Link>
            </div>

            <!-- View Toggle -->
            <div class="flex bg-gray-100 p-1 rounded-lg">
                <button @click="viewMode = 'grid'" :class="['p-2 rounded', viewMode === 'grid' ? 'bg-white shadow text-teal-600' : 'text-gray-400 hover:text-gray-600']" title="Grid View">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </button>
                <button @click="viewMode = 'table'" :class="['p-2 rounded', viewMode === 'table' ? 'bg-white shadow text-teal-600' : 'text-gray-400 hover:text-gray-600']" title="Table View">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Filter Bar -->
        <div class="content-card p-4 mb-4">
            <div class="flex flex-wrap gap-4 items-center">
                <!-- Search -->
                <div class="flex-1 min-w-[200px]">
                    <input 
                        v-model="searchQuery" 
                        type="text" 
                        placeholder="🔍 Search category, code, brand..." 
                        class="input-field w-full"
                    />
                </div>
                
                <!-- Brand Filter -->
                <select v-model="brandFilter" class="input-field w-40">
                    <option value="">All Brands</option>
                    <option v-for="brand in brands" :key="brand.id" :value="brand.id">{{ brand.name }}</option>
                </select>

                <!-- Status Filter -->
                <select v-model="statusFilter" class="input-field w-40">
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                
                <!-- Count -->
                <div class="text-sm text-gray-500">
                    {{ filteredCategories.length }} categories
                </div>
            </div>
        </div>

        <!-- Categories Grid -->
        <div v-if="viewMode === 'grid'" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div v-for="category in filteredCategories" :key="category.id" class="content-card p-5 hover:shadow-xl transition-all">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ category.name }}</h3>
                        <p class="text-gray-400 text-sm">{{ category.brand.name }}</p>
                    </div>
                    <span :class="['px-2 py-1 rounded text-xs', category.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">
                        {{ category.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                
                <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ category.description || 'No description' }}</p>
                
                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="text-xs bg-purple-50 text-purple-700 px-2 py-1 rounded">
                        {{ category.parameter_templates_count }} Parameters
                    </span>
                    <div class="flex gap-2">
                        <Link :href="`/admin/categories/${category.id}/parameters`" class="text-teal-600 text-sm hover:underline">
                            Edit Params
                        </Link>
                        <button @click="openEdit(category)" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button @click="deleteCategory(category)" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        <div v-else class="content-card overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 border-b border-gray-100">
                    <tr>
                        <th @click="toggleSort('name')" class="py-3 px-4 font-medium uppercase text-xs cursor-pointer hover:bg-gray-100">
                            Category Name <span class="text-gray-400">{{ getSortIcon('name') }}</span>
                        </th>
                        <th @click="toggleSort('code')" class="py-3 px-4 font-medium uppercase text-xs cursor-pointer hover:bg-gray-100">
                            Code <span class="text-gray-400">{{ getSortIcon('code') }}</span>
                        </th>
                        <th @click="toggleSort('brand')" class="py-3 px-4 font-medium uppercase text-xs cursor-pointer hover:bg-gray-100">
                            Brand <span class="text-gray-400">{{ getSortIcon('brand') }}</span>
                        </th>
                        <th class="py-3 px-4 font-medium uppercase text-xs">Status</th>
                        <th class="py-3 px-4 font-medium uppercase text-xs">Parameters</th>
                        <th class="py-3 px-4 text-right font-medium uppercase text-xs">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="category in filteredCategories" :key="category.id" class="hover:bg-gray-50">
                        <td class="py-3 px-4 font-medium text-gray-800">{{ category.name }}</td>
                        <td class="py-3 px-4 text-gray-500 font-mono text-xs">{{ category.code }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ category.brand.name }}</td>
                        <td class="py-3 px-4">
                            <span :class="['px-2 py-1 rounded text-xs', category.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">
                                {{ category.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                         <td class="py-3 px-4">
                             <span class="text-xs bg-purple-50 text-purple-700 px-2 py-1 rounded">
                                {{ category.parameter_templates_count }} Params
                            </span>
                         </td>
                        <td class="py-3 px-4 text-right flex justify-end gap-3">
                            <Link :href="`/admin/categories/${category.id}/parameters`" class="text-teal-600 hover:text-teal-800 font-medium text-xs">
                                Manage Params
                            </Link>
                            <button @click="openEdit(category)" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                            <button @click="deleteCategory(category)" class="text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!filteredCategories.length">
                        <td colspan="6" class="py-12 text-center text-gray-500">
                            No categories match your filters
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div v-if="!categories.length" class="content-card p-12 text-center">
            <div class="text-5xl mb-4">📦</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">No Categories Yet</h3>
            <p class="text-gray-500 mb-4">Create product categories to define QC parameters</p>
            <button @click="openCreate" class="btn-primary">+ Add First Category</button>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" @click.self="showModal = false">
            <div class="bg-white rounded-2xl w-full max-w-md p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">
                    {{ editingCategory ? 'Edit Category' : 'Add Category' }}
                </h2>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Brand *</label>
                        <select v-model="form.brand_id" class="input-field">
                            <option value="">Select Brand</option>
                            <option v-for="brand in brands" :key="brand.id" :value="brand.id">{{ brand.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Name *</label>
                        <input v-model="form.name" type="text" class="input-field" placeholder="VCI Paper" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Code *</label>
                        <input v-model="form.code" type="text" class="input-field" placeholder="vci_paper" />
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Description</label>
                        <textarea v-model="form.description" class="input-field" rows="2"></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" v-model="form.is_active" id="is_active" class="rounded" />
                        <label for="is_active" class="text-sm text-gray-600">Active</label>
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
