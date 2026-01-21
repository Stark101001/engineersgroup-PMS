<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showShake = ref(false);

const submit = () => {
    form.clearErrors();
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
        onError: () => {
            // Trigger shake animation on error
            showShake.value = true;
            setTimeout(() => showShake.value = false, 500);
        }
    });
};

const demoUsers = [
    { name: 'System Admin', email: 'admin@engineersgroup.com', role: 'Admin' },
    { name: 'QC Supervisor', email: 'qc@engineersgroup.com', role: 'QC' },
    { name: 'Despatch Mgr', email: 'despatch@engineersgroup.com', role: 'Despatch' },
    { name: 'Gate Security', email: 'gate@engineersgroup.com', role: 'Security' },
    { name: 'Store Manager', email: 'store@engineersgroup.com', role: 'Store' },
];

const quickLogin = (email: string) => {
    form.email = email;
    form.password = '12345';
    submit();
};
</script>

<template>
    <Head title="Login - Engineers Group" />
    
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-[#1A8CBA]/10 blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-[#F58220]/10 blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full bg-[#39B54A]/5 blur-3xl"></div>
        </div>

        <!-- Login Card -->
        <div class="relative w-full max-w-md mx-4">
            <!-- Glow Effect -->
            <div class="absolute -inset-1 bg-gradient-to-r from-[#1A8CBA] via-[#F58220] to-[#39B54A] rounded-3xl blur-lg opacity-30"></div>
            
            <div :class="['relative bg-slate-900/90 backdrop-blur-xl rounded-3xl border border-slate-700/50 p-8 shadow-2xl transition-transform', showShake ? 'animate-shake' : '']">
                <!-- Logo & Header -->
                <div class="text-center mb-8">
                    <div class="flex justify-center mb-4">
                        <img src="/images/logo.png" alt="Engineers Group" class="h-16 w-auto" onerror="this.parentElement.innerHTML = '<div class=\'text-4xl font-extrabold gradient-text\'>Engineers Group</div>'" />
                    </div>
                    <h1 class="text-2xl font-bold text-white">Welcome Back</h1>
                    <p class="text-slate-400 text-sm mt-2">Sign in to Production Management System</p>
                </div>

                <!-- Global Error Message -->
                <div v-if="Object.keys(form.errors).length > 0" class="mb-6 p-4 rounded-xl bg-red-500/20 border-2 border-red-500/60 text-red-200 text-sm text-center">
                    <div class="flex items-center justify-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <p class="font-bold text-red-100">Invalid Credentials</p>
                    </div>
                    <p class="text-red-300">Please check your email and password.</p>
                </div>

                <!-- Status Message -->
                <div v-if="status" class="mb-6 p-4 rounded-xl bg-[#39B54A]/20 border border-[#39B54A]/30 text-[#6EE7B7] text-sm text-center">
                    {{ status }}
                </div>

                <!-- Login Form -->
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                            Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-800/80 border-2 border-slate-700/50 text-white placeholder-slate-500 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-all duration-300"
                                placeholder="admin@engineersgroup.com"
                            />
                        </div>
                        <p v-if="form.errors.email" class="mt-2 text-sm text-red-400">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-300 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input
                                id="password"
                                type="password"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-800/80 border-2 border-slate-700/50 text-white placeholder-slate-500 focus:border-[#1A8CBA] focus:ring-2 focus:ring-[#1A8CBA]/20 transition-all duration-300"
                                placeholder="••••••••"
                            />
                        </div>
                        <p v-if="form.errors.password" class="mt-2 text-sm text-red-400">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer group">
                            <input 
                                type="checkbox" 
                                v-model="form.remember"
                                class="w-4 h-4 rounded border-slate-600 bg-slate-800 text-[#1A8CBA] focus:ring-[#1A8CBA]/20 focus:ring-offset-0"
                            />
                            <span class="ml-2 text-sm text-slate-400 group-hover:text-slate-300 transition-colors">Remember me</span>
                        </label>
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm text-[#1A8CBA] hover:text-[#2BA3D4] transition-colors"
                        >
                            Forgot password?
                        </Link>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-4 px-6 rounded-xl font-bold text-white text-lg transition-all duration-300 relative overflow-hidden group"
                        :class="form.processing ? 'opacity-50 cursor-not-allowed' : ''"
                        style="background: linear-gradient(135deg, #1A8CBA 0%, #147099 100%); box-shadow: 0 8px 24px rgba(26, 140, 186, 0.4);"
                    >
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <svg v-if="form.processing" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ form.processing ? 'Signing in...' : 'Sign In' }}
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-[#2BA3D4] to-[#1A8CBA] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </form>

                <!-- Quick Login Shortcuts -->
                <div class="mt-8 pt-6 border-t border-slate-700/50">
                    <p class="text-xs text-slate-500 text-center mb-3">Quick Login (Click to fill & sign in)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button 
                            v-for="user in demoUsers" 
                            :key="user.email"
                            @click="quickLogin(user.email)"
                            type="button"
                            class="p-2 rounded-lg bg-slate-800/50 hover:bg-slate-700/50 border border-transparent hover:border-slate-600 transition-all text-left group"
                        >
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-medium text-slate-300 group-hover:text-white">{{ user.name }}</span>
                                <span class="text-[10px] uppercase px-1.5 py-0.5 rounded bg-slate-900/50 text-slate-500">{{ user.role }}</span>
                            </div>
                            <p class="text-[10px] text-slate-500 font-mono truncate">{{ user.email }}</p>
                        </button>
                    </div>
                    
                    <!-- Manual Credentials Display -->
                    <div class="mt-6 text-center">
                        <p class="text-xs text-slate-500 mb-2">Or login manually with:</p>
                        <div class="inline-block px-4 py-2 bg-slate-800/50 rounded-lg border border-slate-700/50">
                            <p class="text-xs text-slate-400">Password for ALL users:</p>
                            <p class="font-mono text-[#39B54A] font-bold text-sm tracking-wide">12345</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <p class="text-center text-slate-500 text-xs mt-6">
                    © 2024 Engineers Group. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.gradient-text {
    background: linear-gradient(135deg, #1A8CBA 0%, #F58220 50%, #39B54A 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-8px); }
    20%, 40%, 60%, 80% { transform: translateX(8px); }
}

.animate-shake {
    animation: shake 0.5s ease-in-out;
}
</style>
