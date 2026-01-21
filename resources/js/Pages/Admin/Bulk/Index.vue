<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const activeTab = ref('work-orders');

const tabs = [
    { id: 'work-orders', name: 'Work Orders / Invoices' },
    { id: 'brands', name: 'Brands' },
    { id: 'plants', name: 'Plants / Units' },
    { id: 'parameters', name: 'QC Parameters' },
];

const importForm = useForm({
    file: null as File | null,
    type: 'work-orders',
});

function handleFileUpload(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files) {
        importForm.file = target.files[0];
    }
}

function importData() {
    importForm.type = activeTab.value;
    importForm.post('/admin/bulk/import', {
        onSuccess: () => {
            importForm.reset();
            alert('Import Successful!');
        },
        onError: () => {
           // Errors handled by flash or page props usually
        }
    });
}

</script>

<template>
    <Head title="Bulk Data Management" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">Bulk Data Import / Export</h1>
        </template>

        <div class="content-card p-6">
            <!-- Tabs -->
            <div class="flex border-b border-gray-200 mb-6">
                <button 
                    v-for="tab in tabs" 
                    :key="tab.id"
                    @click="activeTab = tab.id"
                    :class="['px-6 py-3 font-medium text-sm transition-colors', 
                        activeTab === tab.id ? 'border-b-2 border-teal-600 text-teal-600' : 'text-gray-500 hover:text-gray-700']"
                >
                    {{ tab.name }}
                </button>
            </div>

            <!-- Content -->
            <div class="max-w-2xl">
                <div class="mb-8 p-4 bg-teal-50 rounded-lg border border-teal-100">
                    <h3 class="font-bold text-teal-800 mb-2">Import Templates</h3>
                    <p class="text-sm text-gray-600 mb-4">Download blank CSV templates for {{ tabs.find(t => t.id === activeTab)?.name }} to fill in data.</p>
                    <a :href="`/admin/bulk/template/${activeTab}`" class="btn-primary flex items-center gap-2" download target="_blank">
                        <span>📥</span> Download Template
                    </a>
                </div>

                <div class="p-4 bg-white border border-gray-200 rounded-lg">
                    <h3 class="font-bold text-gray-800 mb-2">Import Data</h3>
                    <p class="text-sm text-gray-600 mb-4">Upload an Excel file to bulk add or update records. Please ensure column headers match the export format.</p>
                    
                    <form @submit.prevent="importData" class="space-y-4">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition-colors">
                            <input 
                                type="file" 
                                @change="handleFileUpload" 
                                accept=".xlsx, .xls, .csv"
                                class="w-full"
                                required
                            />
                        </div>

                        <div v-if="importForm.progress" class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-teal-600 h-2.5 rounded-full" :style="{ width: importForm.progress.percentage + '%' }"></div>
                        </div>

                        <div class="flex justify-end">
                            <button 
                                type="submit" 
                                class="btn-accent flex items-center gap-2" 
                                :disabled="importForm.processing || !importForm.file"
                            >
                                <span v-if="importForm.processing">⏳ Importing...</span>
                                <span v-else>📤 Upload & Import</span>
                            </button>
                        </div>
                        
                        <p v-if="importForm.errors.file" class="text-red-500 text-sm mt-2">{{ importForm.errors.file }}</p>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
