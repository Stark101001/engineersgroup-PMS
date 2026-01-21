

<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

interface QcInvoice {
    id: number;
    wo_number: string;
    invoice_number: string;
    po_number: string;
    customer_name: string;
    quantity: number;
    unit: string;
    status: string;
    created_at: string;
    brand: { name: string };
    plant: { name: string };
    category: { name: string };
    latest_qc_check?: {
        supervisor: { name: string };
    };
}

interface Stats {
    total: number;
    pending: number;
    approved: number;
    rejected: number;
}

const props = defineProps<{
    workOrders: { data: QcInvoice[]; links: any };
    stats: Stats;
}>();

// Filter state
const searchQuery = ref('');
const statusFilter = ref('all');
const sortColumn = ref('created_at');
const sortDirection = ref<'asc' | 'desc'>('desc');

// Modal state
const showViewModal = ref(false);
const selectedWorkOrder = ref<QcInvoice | null>(null);

function openViewModal(workOrder: QcInvoice) {
    selectedWorkOrder.value = workOrder;
    showViewModal.value = true;
}

const statusColors: Record<string, string> = {
    pending: 'bg-gray-100 text-gray-700',
    in_production: 'bg-blue-100 text-blue-700',
    pending_qc: 'bg-yellow-100 text-yellow-700',
    qc_approved: 'bg-green-100 text-green-700',
    qc_rejected: 'bg-red-100 text-red-700',
    in_despatch: 'bg-purple-100 text-purple-700',
    dispatched: 'bg-teal-100 text-teal-700',
};

const statusLabels: Record<string, string> = {
    pending: 'Pending',
    in_production: 'In Production',
    pending_qc: 'Pending QC',
    qc_approved: 'QC Approved',
    qc_rejected: 'QC Rejected',
    in_despatch: 'In Despatch',
    dispatched: 'Dispatched',
};

// Filtered and sorted data
const filteredInvoices = computed(() => {
    let result = props.workOrders.data || [];
    
    // Apply search filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(inv => 
            inv.invoice_number?.toLowerCase().includes(query) ||
            inv.wo_number?.toLowerCase().includes(query) ||
            inv.customer_name?.toLowerCase().includes(query) ||
            inv.brand?.name?.toLowerCase().includes(query)
        );
    }
    
    // Apply status filter
    if (statusFilter.value !== 'all') {
        result = result.filter(inv => inv.status === statusFilter.value);
    }
    
    // Apply sorting
    result = [...result].sort((a, b) => {
        let aVal: any = a[sortColumn.value as keyof QcInvoice];
        let bVal: any = b[sortColumn.value as keyof QcInvoice];
        
        if (sortColumn.value === 'brand') {
            aVal = a.brand?.name || '';
            bVal = b.brand?.name || '';
        }
        
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        
        if (sortDirection.value === 'asc') {
            return aVal > bVal ? 1 : -1;
        } else {
            return aVal < bVal ? 1 : -1;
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
</script>

<template>
    <Head title="QC Invoices" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">QC Invoices / Shipments</h1>
        </template>

        <!-- Stats Dashboard -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 md:gap-6 mb-8 mt-4">
            <!-- Total Card -->
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-[#1A8CBA]">{{ stats.total }}</p>
                        <p class="stat-card-label">Total Invoices</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">📋</span></div>
                </div>
            </div>

            <!-- Pending Card -->
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-[#F58220]">{{ stats.pending }}</p>
                        <p class="stat-card-label">Pending QC</p>
                    </div>
                    <div class="icon-box relative">
                         <span class="text-2xl">⏳</span>
                         <span v-if="stats.pending > 0" class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    </div>
                </div>
            </div>

            <!-- Approved Card -->
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                       <p class="stat-card-value" style="background: linear-gradient(135deg, #39B54A, #6EE7B7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ stats.approved }}</p>
                        <p class="stat-card-label">QC Passed</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">✅</span></div>
                </div>
            </div>

            <!-- Rejected Card -->
            <div class="stat-card !p-3 md:!p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-card-value text-red-500">{{ stats.rejected }}</p>
                        <p class="stat-card-label">Rejected</p>
                    </div>
                    <div class="icon-box"><span class="text-2xl">⛔</span></div>
                </div>
            </div>
        </div>

        <!-- Action Buttons (Restored Original) -->
        <div class="flex gap-3 mb-4">
            <Link href="/workorders/create?mode=ocr" class="btn-accent flex items-center gap-2">
                📷 Scan Document (OCR)
            </Link>
            <Link href="/workorders/create" class="btn-secondary flex items-center gap-2">
                📝 Add Invoice
            </Link>
        </div>

        <!-- Filter Bar (Restored Original Style, kept layout) -->
        <div class="content-card p-4 mb-4">
            <div class="flex flex-wrap gap-4 items-center">
                <!-- Search -->
                <div class="flex-1 min-w-[200px]">
                    <input 
                        v-model="searchQuery" 
                        type="text" 
                        placeholder="🔍 Search invoice, WO, customer..." 
                        class="input-field w-full"
                    />
                </div>
                
                <!-- Status Filter -->
                <select v-model="statusFilter" class="input-field w-40">
                    <option value="all">All Status</option>
                    <option value="pending_qc">Pending QC</option>
                    <option value="qc_approved">QC Approved</option>
                    <option value="qc_rejected">QC Rejected</option>
                    <option value="in_despatch">In Despatch</option>
                    <option value="dispatched">Dispatched</option>
                </select>
            </div>
        </div>

        <!-- Invoices List (Desktop Table) -->
        <div class="hidden md:block content-card overflow-hidden overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th @click="toggleSort('invoice_number')" class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                            Invoice # <span class="text-gray-400">{{ getSortIcon('invoice_number') }}</span>
                        </th>
                        <th @click="toggleSort('wo_number')" class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                            Work Order <span class="text-gray-400">{{ getSortIcon('wo_number') }}</span>
                        </th>
                        <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">
                            Supervisor Info
                        </th>
                        <th @click="toggleSort('customer_name')" class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                            Customer <span class="text-gray-400">{{ getSortIcon('customer_name') }}</span>
                        </th>
                        <th @click="toggleSort('quantity')" class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                            Quantity <span class="text-gray-400">{{ getSortIcon('quantity') }}</span>
                        </th>
                        <th @click="toggleSort('status')" class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                            Status <span class="text-gray-400">{{ getSortIcon('status') }}</span>
                        </th>
                        <th class="text-right py-3 px-4 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="inv in filteredInvoices" :key="inv.id" class="hover:bg-gray-50">
                        <td class="py-3 px-4">
                            <p class="font-bold text-gray-800">{{ inv.invoice_number || '-' }}</p>
                            <p class="text-gray-400 text-xs">PO: {{ inv.po_number || '-' }}</p>
                        </td>
                        <td class="py-3 px-4 text-gray-600">{{ inv.wo_number || '-' }}</td>
                        <td class="py-3 px-4">
                            <div v-if="inv.latest_qc_check?.supervisor">
                                <p class="text-sm font-medium text-gray-800">Checked by</p>
                                <p class="text-xs text-teal-600">{{ inv.latest_qc_check.supervisor.name }}</p>
                            </div>
                            <div v-else>
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">Added</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-gray-600">{{ inv.customer_name || '-' }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ inv.quantity }} {{ inv.unit }}</td>
                        <td class="py-3 px-4">
                            <span :class="['px-2 py-1 rounded text-xs', statusColors[inv.status]]">
                                {{ statusLabels[inv.status] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <button @click="openViewModal(inv)" class="text-teal-600 hover:text-teal-800 text-sm font-medium mr-3">View</button>
                            <Link v-if="inv.status === 'pending_qc'" :href="`/qc/workorder/${inv.id}`" class="btn-accent text-xs">
                                Start QC
                            </Link>
                            <Link v-if="['qc_approved', 'qc_rejected'].includes(inv.status)" :href="`/qc/report/${inv.id}`" class="btn-secondary text-xs">
                                Report
                            </Link>
                        </td>
                    </tr>
                    <tr v-if="!filteredInvoices.length">
                        <td colspan="7" class="py-12 text-center">
                            <div class="text-5xl mb-4">📋</div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">No Invoices Registered</h3>
                            <p class="text-gray-500">Add an invoice/shipment for QC checking</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Invoices List (Mobile Cards) -->
        <div class="md:hidden space-y-4">
            <div v-for="inv in filteredInvoices" :key="inv.id" class="content-card p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ inv.invoice_number || '-' }}</h3>
                        <p class="text-xs text-gray-400">WO: {{ inv.wo_number }}</p>
                    </div>
                    <span :class="['px-2 py-1 rounded text-xs whitespace-nowrap', statusColors[inv.status]]">
                        {{ statusLabels[inv.status] }}
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-3 mb-3 text-sm">
                    <div>
                        <span class="block text-gray-400 text-xs">Customer</span>
                        <span class="font-medium text-gray-700 truncate block">{{ inv.customer_name }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-400 text-xs">Quantity</span>
                        <span class="font-medium text-gray-700">{{ inv.quantity }} {{ inv.unit }}</span>
                    </div>
                </div>

                <div v-if="inv.latest_qc_check?.supervisor" class="text-xs text-gray-500 mb-3 bg-gray-50 p-2 rounded">
                    Checked by <span class="font-bold text-teal-600">{{ inv.latest_qc_check.supervisor.name }}</span>
                </div>

                <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                    <button @click="openViewModal(inv)" class="flex-1 py-2 text-teal-600 font-medium text-sm bg-teal-50 rounded-lg hover:bg-teal-100 transition-colors">
                        View Details
                    </button>
                    <Link v-if="inv.status === 'pending_qc'" :href="`/qc/workorder/${inv.id}`" class="flex-1 py-2 text-center text-white font-medium text-sm bg-[#F58220] rounded-lg hover:bg-[#e0761d] transition-colors shadow-sm">
                        Start QC
                    </Link>
                    <Link v-if="['qc_approved', 'qc_rejected'].includes(inv.status)" :href="`/qc/report/${inv.id}`" class="flex-1 py-2 text-center text-gray-700 font-medium text-sm bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        Report
                    </Link>
                </div>
            </div>
            
            <!-- Empty State Mobile -->
            <div v-if="!filteredInvoices.length" class="text-center py-8 bg-white rounded-xl shadow-sm">
                 <div class="text-4xl mb-3">📋</div>
                <h3 class="text-gray-800 font-bold">No Invoices</h3>
                <p class="text-gray-400 text-sm">No records found</p>
            </div>
        </div>
            <!-- Simple Pagination Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex justify-between items-center rounded-b-xl">
                <span>Showing {{ filteredInvoices.length }} records</span>
            </div>

        <!-- View Detail Modal -->
        <!-- Kept exactly as is but with fixed link logic -->
        <div v-if="showViewModal && selectedWorkOrder" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all" @click.self="showViewModal = false">
            <div class="bg-white rounded-2xl w-full max-w-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh] animate-popup">
                <!-- Modal Header -->
                <div class="bg-gray-50 px-8 py-5 border-b border-gray-100 flex justify-between items-center">
                    <div>
                         <h2 class="text-xl font-bold text-gray-800">Invoice Details</h2>
                         <p class="text-sm text-gray-500 tracking-wide">{{ selectedWorkOrder.invoice_number }}</p>
                    </div>
                    <button @click="showViewModal = false" class="text-gray-400 hover:text-red-500 transition-colors p-1 hover:bg-red-50 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-8 overflow-y-auto">
                    <div class="grid grid-cols-2 gap-y-6 gap-x-8 mb-8">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Customer</label>
                            <p class="text-gray-800 font-semibold text-lg">{{ selectedWorkOrder.customer_name }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Status</label>
                            <span :class="['px-3 py-1 rounded-full text-xs font-bold inline-block', statusColors[selectedWorkOrder.status]]">
                                {{ statusLabels[selectedWorkOrder.status] }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Work Order #</label>
                            <p class="text-gray-700 font-medium">{{ selectedWorkOrder.wo_number }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">PO Number</label>
                            <p class="text-gray-700 font-medium font-mono">{{ selectedWorkOrder.po_number || 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Brand</label>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                                <p class="text-gray-700 font-medium">{{ selectedWorkOrder.brand?.name }}</p>
                            </div>
                        </div>
                         <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Plant</label>
                             <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                                <p class="text-gray-700 font-medium">{{ selectedWorkOrder.plant?.name }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Product Category</label>
                            <p class="text-gray-700 font-medium">{{ selectedWorkOrder.category?.name }}</p>
                        </div>
                         <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Quantity</label>
                            <p class="text-gray-800 font-bold text-2xl">{{ selectedWorkOrder.quantity.toLocaleString() }} <span class="text-sm text-gray-500 font-normal">{{ selectedWorkOrder.unit }}</span></p>
                        </div>
                    </div>

                    <!-- QC Summary if checked -->
                    <div v-if="selectedWorkOrder.latest_qc_check" class="bg-blue-50/50 rounded-2xl p-5 border border-blue-100/50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-8 rounded-full bg-[#1A8CBA] text-white flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-800">QC Verified</h3>
                        </div>
                         <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                             <span class="font-medium">Checked by:</span>
                             <span class="text-[#1A8CBA] font-bold">{{ selectedWorkOrder.latest_qc_check.supervisor?.name }}</span>
                         </div>
                         <p class="text-sm text-gray-500 leading-relaxed">
                             This invoice has undergone Quality Check. Please review the full report for parameter details and images.
                         </p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex justify-end gap-4">
                    <button @click="showViewModal = false" class="px-6 py-2.5 rounded-xl text-gray-600 font-medium hover:bg-gray-200 transition-colors">Close</button>
                    <Link :href="selectedWorkOrder.status === 'pending_qc' ? `/qc/workorder/${selectedWorkOrder.id}` : `/qc/report/${selectedWorkOrder.id}`" class="px-6 py-2.5 bg-[#1A8CBA] text-white rounded-xl font-medium shadow-lg shadow-blue-200 hover:bg-[#157a9e] hover:shadow-xl transition-all flex items-center gap-2">
                        {{ selectedWorkOrder.status === 'pending_qc' ? 'Start QC Check' : 'View Full QC Report' }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
@keyframes popup {
    0% { transform: scale(0.95); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
.animate-popup {
    animation: popup 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
</style>

