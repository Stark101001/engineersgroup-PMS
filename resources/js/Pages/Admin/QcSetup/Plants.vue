<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

interface Plant {
    id: number;
    name: string;
    code: string;
    location: string;
    contact_person: string;
    contact_phone: string;
    is_active: boolean;
}

const props = defineProps<{
    plants: Plant[];
}>();

const showModal = ref(false);
const editingPlant = ref<Plant | null>(null);
const viewMode = ref<'grid' | 'table'>('table'); // Default to Table

// Filter & Sort State
const searchQuery = ref('');
const statusFilter = ref('all');
const sortColumn = ref('name');
const sortDirection = ref<'asc' | 'desc'>('asc');

// Computed Data
const filteredPlants = computed(() => {
    let result = props.plants || [];
    
    // Search
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(p => 
            p.name.toLowerCase().includes(query) ||
            p.code.toLowerCase().includes(query) ||
            p.location?.toLowerCase().includes(query) ||
            p.contact_person?.toLowerCase().includes(query)
        );
    }
    
    // Status Filter
    if (statusFilter.value !== 'all') {
        const isActive = statusFilter.value === 'active';
        result = result.filter(p => p.is_active === isActive);
    }
    
    // Sort
    result = [...result].sort((a, b) => {
        let aVal: any = a[sortColumn.value as keyof Plant];
        let bVal: any = b[sortColumn.value as keyof Plant];
        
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
    name: '',
    code: '',
    location: '',
    contact_person: '',
    contact_phone: '',
    is_active: true,
});

function openCreate() {
    editingPlant.value = null;
    form.reset();
    showModal.value = true;
}

function openEdit(plant: Plant) {
    editingPlant.value = plant;
    form.name = plant.name;
    form.code = plant.code;
    form.location = plant.location || '';
    form.contact_person = plant.contact_person || '';
    form.contact_phone = plant.contact_phone || '';
    form.is_active = plant.is_active;
    showModal.value = true;
}

function submit() {
    if (editingPlant.value) {
        form.put(`/admin/plants/${editingPlant.value.id}`, {
            onSuccess: () => { showModal.value = false; form.reset(); }
        });
    } else {
        form.post('/admin/plants', {
            onSuccess: () => { showModal.value = false; form.reset(); }
        });
    }
}

function deletePlant(plant: Plant) {
    if (confirm(`Delete "${plant.name}"?`)) {
        router.delete(`/admin/plants/${plant.id}`);
    }
}
</script>

<template>
    <Head title="Manage Plants" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link href="/admin/qc-setup" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <h1 class="text-lg font-semibold text-gray-800">Manufacturing Plants</h1>
            </div>
        </template>

        <!-- Actions Bar -->
        <div class="flex flex-wrap items-center justify-between mb-4 gap-4">
            <div class="flex items-center gap-3">
                <button @click="openCreate" class="btn-primary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Plant
                </button>
                <a href="/admin/bulk/export/plants" class="btn-secondary text-xs flex items-center gap-2" title="Export">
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
                        placeholder="🔍 Search plant, code, city..." 
                        class="input-field w-full"
                    />
                </div>
                
                <!-- Status Filter -->
                <select v-model="statusFilter" class="input-field w-40">
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                
                <!-- Count -->
                <div class="text-sm text-gray-500">
                    {{ filteredPlants.length }} plants
                </div>
            </div>
        </div>

        <!-- Plants Grid -->
        <div v-if="viewMode === 'grid'" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div v-for="plant in filteredPlants" :key="plant.id" class="content-card p-5 hover:shadow-xl transition-all">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ plant.name }}</h3>
                        <p class="text-gray-400 text-xs font-mono">{{ plant.code }}</p>
                    </div>
                    <span :class="['px-2 py-1 rounded text-xs', plant.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">
                        {{ plant.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                
                <div class="space-y-2 mb-4 text-sm">
                    <p v-if="plant.location" class="text-gray-600"><span class="text-gray-400">📍</span> {{ plant.location }}</p>
                    <p v-if="plant.contact_person" class="text-gray-600"><span class="text-gray-400">👤</span> {{ plant.contact_person }}</p>
                </div>
                
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                    <button @click="openEdit(plant)" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </button>
                    <button @click="deletePlant(plant)" class="text-red-400 hover:text-red-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Plants Table -->
        <div v-else class="content-card overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 border-b border-gray-100">
                    <tr>
                        <th @click="toggleSort('name')" class="py-3 px-4 font-medium uppercase text-xs cursor-pointer hover:bg-gray-100">
                            Plant Name <span class="text-gray-400">{{ getSortIcon('name') }}</span>
                        </th>
                        <th @click="toggleSort('code')" class="py-3 px-4 font-medium uppercase text-xs cursor-pointer hover:bg-gray-100">
                            Code <span class="text-gray-400">{{ getSortIcon('code') }}</span>
                        </th>
                        <th @click="toggleSort('location')" class="py-3 px-4 font-medium uppercase text-xs cursor-pointer hover:bg-gray-100">
                            Location <span class="text-gray-400">{{ getSortIcon('location') }}</span>
                        </th>
                        <th class="py-3 px-4 font-medium uppercase text-xs">Status</th>
                        <th class="py-3 px-4 font-medium uppercase text-xs">Contact</th>
                        <th class="py-3 px-4 text-right font-medium uppercase text-xs">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="plant in filteredPlants" :key="plant.id" class="hover:bg-gray-50">
                        <td class="py-3 px-4 font-bold text-gray-800">{{ plant.name }}</td>
                        <td class="py-3 px-4 text-gray-500 font-mono text-xs">{{ plant.code }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ plant.location || '-' }}</td>
                        <td class="py-3 px-4">
                            <span :class="['px-2 py-1 rounded text-xs', plant.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">
                                {{ plant.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-xs text-gray-500">
                             <div v-if="plant.contact_person">👤 {{ plant.contact_person }}</div>
                             <div v-if="plant.contact_phone">📞 {{ plant.contact_phone }}</div>
                        </td>
                        <td class="py-3 px-4 text-right flex justify-end gap-2">
                             <button @click="openEdit(plant)" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                            <button @click="deletePlant(plant)" class="text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!filteredPlants.length">
                        <td colspan="7" class="py-12 text-center text-gray-500">
                            No plants match your filter
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div v-if="!plants.length" class="content-card p-12 text-center">
            <div class="text-5xl mb-4">🏭</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">No Plants Yet</h3>
            <p class="text-gray-500 mb-4">Add manufacturing plants to your system</p>
            <button @click="openCreate" class="btn-primary">+ Add First Plant</button>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" @click.self="showModal = false">
            <div class="bg-white rounded-2xl w-full max-w-md p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">
                    {{ editingPlant ? 'Edit Plant' : 'Add Plant' }}
                </h2>
                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Name *</label>
                            <input v-model="form.name" type="text" class="input-field" placeholder="Plant Name" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Code *</label>
                            <input v-model="form.code" type="text" class="input-field" placeholder="PLT-001" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Location</label>
                        <input v-model="form.location" type="text" class="input-field" placeholder="City, State" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Contact Person</label>
                            <input v-model="form.contact_person" type="text" class="input-field" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Phone</label>
                            <input v-model="form.contact_phone" type="text" class="input-field" />
                        </div>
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
