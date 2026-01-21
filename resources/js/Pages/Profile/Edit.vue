<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    user: {
        id: number;
        name: string;
        email: string;
        mobile: string | null;
        photo: string | null;
    };
}>();

// Profile form
const profileForm = useForm({
    name: props.user.name,
    mobile: props.user.mobile || '',
    photo: null as File | null,
});

// Password form
const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const photoPreview = ref<string | null>(props.user.photo);
const showSuccess = ref(false);

function handlePhotoChange(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        profileForm.photo = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            photoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
}

function updateProfile() {
    profileForm.post('/profile', {
        preserveScroll: true,
        onSuccess: () => {
            showSuccess.value = true;
            setTimeout(() => showSuccess.value = false, 3000);
        }
    });
}

function updatePassword() {
    passwordForm.put('/profile/password', {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            showSuccess.value = true;
            setTimeout(() => showSuccess.value = false, 3000);
        }
    });
}
</script>

<template>
    <Head title="My Profile" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-800">My Profile</h1>
        </template>

        <!-- Success Message -->
        <div v-if="showSuccess" class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Profile updated successfully!
        </div>

        <!-- Two Column Layout -->
        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Left Column - Forms (2/3 width) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Profile Information -->
                <div class="content-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-5 bg-[#1A8CBA] rounded-full"></span>
                        Profile Information
                    </h2>
                    <form @submit.prevent="updateProfile" class="space-y-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Full Name *</label>
                            <input v-model="profileForm.name" type="text" class="input-field" placeholder="Your name" />
                            <p v-if="profileForm.errors.name" class="text-red-500 text-sm mt-1">{{ profileForm.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Email Address</label>
                            <input :value="user.email" type="email" class="input-field bg-gray-50 text-gray-500 cursor-not-allowed" disabled />
                            <p class="text-gray-400 text-xs mt-1">Email cannot be changed</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Mobile Number</label>
                            <input v-model="profileForm.mobile" type="tel" class="input-field" placeholder="+91 9876543210" />
                            <p v-if="profileForm.errors.mobile" class="text-red-500 text-sm mt-1">{{ profileForm.errors.mobile }}</p>
                        </div>

                        <button type="submit" :disabled="profileForm.processing" class="btn-primary">
                            {{ profileForm.processing ? 'Saving...' : '✓ Save Changes' }}
                        </button>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="content-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-5 bg-[#F58220] rounded-full"></span>
                        Change Password
                    </h2>
                    <form @submit.prevent="updatePassword" class="space-y-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Current Password *</label>
                            <input v-model="passwordForm.current_password" type="password" class="input-field" placeholder="••••••••" />
                            <p v-if="passwordForm.errors.current_password" class="text-red-500 text-sm mt-1">{{ passwordForm.errors.current_password }}</p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-500 mb-1">New Password *</label>
                                <input v-model="passwordForm.password" type="password" class="input-field" placeholder="••••••••" />
                                <p v-if="passwordForm.errors.password" class="text-red-500 text-sm mt-1">{{ passwordForm.errors.password }}</p>
                            </div>

                            <div>
                                <label class="block text-sm text-gray-500 mb-1">Confirm Password *</label>
                                <input v-model="passwordForm.password_confirmation" type="password" class="input-field" placeholder="••••••••" />
                            </div>
                        </div>

                        <button type="submit" :disabled="passwordForm.processing" class="btn-accent">
                            {{ passwordForm.processing ? 'Updating...' : '🔒 Update Password' }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column - Photo (1/3 width) -->
            <div class="lg:col-span-1">
                <div class="content-card p-6 sticky top-20">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-5 bg-emerald-500 rounded-full"></span>
                        Profile Photo
                    </h2>
                    <div class="text-center">
                        <div class="relative inline-block mb-4">
                            <div class="w-32 h-32 rounded-full bg-gradient-to-br from-[#1A8CBA] to-[#147099] flex items-center justify-center text-white text-4xl font-bold shadow-xl overflow-hidden mx-auto">
                                <img v-if="photoPreview" :src="photoPreview" class="w-full h-full object-cover" />
                                <span v-else>{{ user.name.charAt(0) }}</span>
                            </div>
                        </div>
                        <label class="btn-secondary cursor-pointer block mb-2">
                            📷 Change Photo
                            <input type="file" accept="image/*" class="hidden" @change="handlePhotoChange" />
                        </label>
                        <p class="text-gray-400 text-xs">JPG, PNG. Max 2MB</p>

                        <div class="mt-6 pt-6 border-t border-gray-100 text-left">
                            <p class="text-gray-400 text-xs mb-2">Account Info</p>
                            <p class="text-gray-700 font-medium">{{ user.name }}</p>
                            <p class="text-gray-500 text-sm">{{ user.email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
