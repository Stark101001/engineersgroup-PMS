<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

interface User {
    id: number;
    name: string;
    email: string;
    role: string;
    plant_id?: number | null;
    plant?: { name: string };
    is_active: boolean;
}

interface Role {
    value: string;
    label: string;
}

const props = defineProps<{
    users: User[];
    roles: Role[];
    plants: Array<{ id: number; name: string }>;
}>();

const showModal = ref(false);
const editingUser = ref<User | null>(null);
const showDeleteConfirm = ref(false);
const userToDelete = ref<User | null>(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'supervisor',
    plant_id: null as number | null,
    is_active: true,
});

const modalTitle = computed(() => editingUser.value ? 'Edit User' : 'Add New User');

const roleColors: Record<string, string> = {
    admin: 'bg-purple-100 text-purple-800 border-purple-200',
    supervisor: 'bg-blue-100 text-blue-800 border-blue-200',
    despatch_manager: 'bg-orange-100 text-orange-800 border-orange-200',
    gate_security: 'bg-green-100 text-green-800 border-green-200',
    store_manager: 'bg-cyan-100 text-cyan-800 border-cyan-200',
};

function formatRole(role: string): string {
    const found = props.roles.find(r => r.value === role);
    return found ? found.label : role;
}

function openCreateModal() {
    editingUser.value = null;
    form.reset();
    form.is_active = true;
    form.role = 'supervisor';
    form.plant_id = null;
    showModal.value = true;
}

function openEditModal(user: User) {
    editingUser.value = user;
    form.name = user.name;
    form.email = user.email;
    form.password = '';
    form.role = user.role;
    form.plant_id = user.plant_id || null;
    form.is_active = user.is_active;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    editingUser.value = null;
    form.reset();
}

function submitForm() {
    if (editingUser.value) {
        form.put(`/admin/users/${editingUser.value.id}`, {
            onSuccess: () => closeModal(),
            preserveScroll: true,
        });
    } else {
        form.post('/admin/users', {
            onSuccess: () => closeModal(),
            preserveScroll: true,
        });
    }
}

function toggleStatus(user: User) {
    useForm({}).post(`/admin/users/${user.id}/toggle`, {
        preserveScroll: true,
    });
}

function confirmDelete(user: User) {
    userToDelete.value = user;
    showDeleteConfirm.value = true;
}

function deleteUser() {
    if (userToDelete.value) {
        useForm({}).delete(`/admin/users/${userToDelete.value.id}`, {
            onFinish: () => {
                showDeleteConfirm.value = false;
                userToDelete.value = null;
            },
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="User Management" />
    
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-bold text-gray-800">User Management</h1>
        </template>

        <div class="space-y-6">
            <!-- Header with Add Button -->
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600">Manage system users and their roles</p>
                </div>
                <button
                    @click="openCreateModal"
                    class="flex items-center gap-2 px-4 py-2.5 bg-[#1A8CBA] text-white rounded-xl font-medium hover:bg-[#147099] transition-colors shadow-lg shadow-[#1A8CBA]/20"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add User
                </button>
            </div>

            <!-- Success Message -->
            <div v-if="$page.props.flash?.success" class="p-4 bg-green-50 border border-green-200 rounded-xl text-green-700">
                {{ $page.props.flash.success }}
            </div>

            <!-- Warning Message -->
            <div v-if="$page.props.flash?.warning" class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-700 flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span>{{ $page.props.flash.warning }}</span>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit</th>
                            <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#1A8CBA] to-[#147099] flex items-center justify-center text-white font-bold">
                                        {{ user.name.charAt(0) }}
                                    </div>
                                    <span class="font-medium text-gray-900">{{ user.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <span :class="['px-3 py-1 rounded-full text-xs font-medium border', roleColors[user.role] || 'bg-gray-100 text-gray-800']">
                                    {{ formatRole(user.role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span v-if="user.plant" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-700">
                                    🏭 {{ user.plant.name }}
                                </span>
                                <span v-else class="text-xs text-gray-400 italic">All Units</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    @click="toggleStatus(user)"
                                    :class="[
                                        'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors duration-200',
                                        user.is_active ? 'bg-green-500' : 'bg-gray-300'
                                    ]"
                                >
                                    <span :class="[
                                        'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 mt-0.5',
                                        user.is_active ? 'translate-x-5 ml-0.5' : 'translate-x-0.5'
                                    ]" />
                                </button>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        @click="openEditModal(user)"
                                        class="p-2 text-gray-400 hover:text-[#1A8CBA] hover:bg-[#1A8CBA]/10 rounded-lg transition-colors"
                                        title="Edit"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        @click="confirmDelete(user)"
                                        class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="users.length === 0" class="p-12 text-center text-gray-500">
                    No users found. Click "Add User" to create one.
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Teleport to="body">
            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="closeModal"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900">{{ modalTitle }}</h3>
                    </div>
                    
                    <form @submit.prevent="submitForm" class="p-6 space-y-5">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-colors"
                                placeholder="Enter name"
                            />
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-500">{{ form.errors.name }}</p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-colors"
                                placeholder="Enter email"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-sm text-red-500">{{ form.errors.email }}</p>
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Password
                                <span v-if="editingUser" class="text-gray-400 font-normal">(leave blank to keep current)</span>
                            </label>
                            <input
                                v-model="form.password"
                                type="password"
                                :required="!editingUser"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-colors"
                                placeholder="Enter password"
                            />
                            <p v-if="form.errors.password" class="mt-1 text-sm text-red-500">{{ form.errors.password }}</p>
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <select
                                v-model="form.role"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-colors"
                            >
                                <option v-for="role in roles" :key="role.value" :value="role.value">
                                    {{ role.label }}
                                </option>
                            </select>
                        </div>

                        <!-- Plant Assignment -->
                        <div v-if="form.role !== 'admin'">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Unit</label>
                            <select
                                v-model="form.plant_id"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-colors"
                            >
                                <option :value="null">Select a Unit...</option>
                                <option v-for="plant in plants" :key="plant.id" :value="plant.id">
                                    {{ plant.name }}
                                </option>
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Leave empty if user needs access to all units (or is Admin)</p>
                        </div>

                        <!-- Active Status -->
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="form.is_active = !form.is_active"
                                :class="[
                                    'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors duration-200',
                                    form.is_active ? 'bg-green-500' : 'bg-gray-300'
                                ]"
                            >
                                <span :class="[
                                    'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 mt-0.5',
                                    form.is_active ? 'translate-x-5 ml-0.5' : 'translate-x-0.5'
                                ]" />
                            </button>
                            <span class="text-sm text-gray-700">Active</span>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button
                                type="button"
                                @click="closeModal"
                                class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex-1 px-4 py-2.5 bg-[#1A8CBA] text-white rounded-xl font-medium hover:bg-[#147099] transition-colors disabled:opacity-50"
                            >
                                {{ form.processing ? 'Saving...' : (editingUser ? 'Update' : 'Create') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- Delete Confirmation Modal -->
        <Teleport to="body">
            <div v-if="showDeleteConfirm" class="fixed inset-0 z-50 flex items-center justify-center">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showDeleteConfirm = false"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-6">
                    <div class="text-center">
                        <div class="w-12 h-12 rounded-full bg-red-100 mx-auto flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Delete User</h3>
                        <p class="text-gray-600 mb-6">
                            Are you sure you want to delete <strong>{{ userToDelete?.name }}</strong>? This action cannot be undone.
                        </p>
                        <div class="flex gap-3">
                            <button
                                @click="showDeleteConfirm = false"
                                class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                @click="deleteUser"
                                class="flex-1 px-4 py-2.5 bg-red-500 text-white rounded-xl font-medium hover:bg-red-600 transition-colors"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </AuthenticatedLayout>
</template>
