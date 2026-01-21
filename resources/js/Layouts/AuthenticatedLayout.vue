<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const showProfileMenu = ref(false);
const showSettings = ref(false);
const showHeaderMenu = ref(false);
const showMobileSidebar = ref(false); // Mobile sidebar state
const page = usePage();

const user = computed(() => page.props.auth?.user);
const userRole = computed(() => user.value?.role || 'supervisor');

const navigationItems = computed(() => {
    const items = [
        { name: 'Dashboard', href: '/dashboard', icon: 'dashboard', roles: ['admin', 'supervisor', 'despatch_manager', 'gate_security', 'store_manager'] },
        { name: 'QC Invoices', href: '/workorders', icon: 'workorder', roles: ['admin', 'supervisor'] },
        { name: 'Despatch', href: '/despatch', icon: 'despatch', roles: ['admin', 'despatch_manager'] },
        { name: 'Gate Verification', href: '/gate', icon: 'gate', roles: ['admin', 'gate_security'] },
        { name: 'Inward Materials', href: '/inward', icon: 'inward', roles: ['admin', 'supervisor', 'store_manager'] },
        { name: 'Stock Management', href: '/stock', icon: 'stock', roles: ['admin', 'store_manager'] },
    ];
    return items.filter(item => item.roles.includes(userRole.value) || userRole.value === 'admin');
});

const settingsItems = computed(() => {
    if (!['admin', 'supervisor'].includes(userRole.value)) return [];
    
    const items = [
        { name: 'General Setup', href: '/admin/qc-setup' },
        { name: 'Brands', href: '/admin/brands' },
        { name: 'Plants', href: '/admin/plants' },
        { name: 'Categories', href: '/admin/categories' },
        { name: 'Bulk Import/Export', href: '/admin/bulk' },
    ];
    
    if (userRole.value === 'admin') {
        items.push({ name: 'User Management', href: '/admin/users' });
    }
    
    return items;
});

function isActive(href: string): boolean {
    return window.location.pathname === href || window.location.pathname.startsWith(href + '/');
}

function isSettingsActive(): boolean {
    return settingsItems.value.some(item => isActive(item.href));
}

if (isSettingsActive()) {
    showSettings.value = true;
}

function formatRole(role: string): string {
    return role.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
}

function toggleProfileMenu() {
    showProfileMenu.value = !showProfileMenu.value;
    showHeaderMenu.value = false;
}

function toggleHeaderMenu() {
    showHeaderMenu.value = !showHeaderMenu.value;
    showProfileMenu.value = false;
}

function toggleSettings() {
    showSettings.value = !showSettings.value;
}

function closeAllMenus() {
    showProfileMenu.value = false;
    showHeaderMenu.value = false;
    showMobileSidebar.value = false;
}
</script>

<template>
    <div class="flex min-h-screen bg-[#F0F4F8]">
        <!-- Mobile Sidebar Overlay -->
        <div v-if="showMobileSidebar" class="fixed inset-0 bg-black/50 z-40 lg:hidden" @click="showMobileSidebar = false"></div>

        <!-- Sidebar -->
        <aside :class="[
            'fixed inset-y-0 left-0 z-50 w-60 bg-[#1A8CBA] flex flex-col shadow-2xl transition-transform duration-300 transform lg:translate-x-0',
            showMobileSidebar ? 'translate-x-0' : '-translate-x-full'
        ]">
            <!-- Logo Area -->
            <div class="p-4 border-b border-white/10 flex items-center justify-between">
                <Link href="/dashboard" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-lg flex-shrink-0">
                        <img src="/images/logo.png" alt="Engineers Group" class="h-7 w-7 object-contain" onerror="this.parentElement.innerHTML = '<span class=\'text-lg\'>⚙️</span>'" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white/90 text-xs leading-tight font-medium">Production</p>
                        <p class="text-white/90 text-xs leading-tight font-medium">Management System</p>
                    </div>
                </Link>
                <!-- Mobile Close Button -->
                <button @click="showMobileSidebar = false" class="lg:hidden text-white hover:bg-white/10 p-1 rounded">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <Link 
                    v-for="item in navigationItems" 
                    :key="item.name"
                    :href="item.href"
                    :class="[
                        'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200',
                        isActive(item.href) 
                            ? 'bg-white text-[#1A8CBA] shadow-lg transform scale-[1.02]' 
                            : 'text-white/90 hover:bg-white/15'
                    ]"
                >
                     <svg v-if="item.icon === 'dashboard'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <svg v-else-if="item.icon === 'workorder'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <svg v-else-if="item.icon === 'qc'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <svg v-else-if="item.icon === 'despatch'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <svg v-else-if="item.icon === 'gate'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                    </svg>
                    <svg v-else-if="item.icon === 'inward'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                    </svg>
                    <svg v-else-if="item.icon === 'stock'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>{{ item.name }}</span>
                    <span v-if="item.soon" class="ml-auto text-[10px] bg-white/20 px-1.5 py-0.5 rounded">Soon</span>
                </Link>

                <div v-if="settingsItems.length > 0" class="pt-2">
                    <button 
                        @click.stop="toggleSettings"
                        :class="[
                            'w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200',
                            isSettingsActive() ? 'bg-white/10 text-white' : 'text-white/90 hover:bg-white/15'
                        ]"
                    >
                         <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Settings</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': showSettings }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    
                     <div v-show="showSettings" class="mt-1 space-y-1 pl-4">
                        <Link 
                            v-for="subItem in settingsItems" 
                            :key="subItem.name" 
                            :href="subItem.href"
                             :class="[
                                'block w-full text-left px-4 py-2 rounded-lg text-xs font-medium transition-colors',
                                isActive(subItem.href)
                                    ? 'bg-white text-[#1A8CBA] shadow-sm'
                                    : 'text-white/70 hover:text-white hover:bg-white/10'
                            ]"
                        >
                            {{ subItem.name }}
                        </Link>
                    </div>
                </div>
            </nav>

            <!-- Sidebar User Profile -->
            <div class="px-3 pb-3">
                 <div class="bg-[#2196C7] rounded-xl py-4 px-4">
                    <Link href="/profile" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#F58220] flex items-center justify-center text-white font-bold text-base">
                            {{ user?.name?.charAt(0) || 'A' }}
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm leading-tight">{{ user?.name || 'Admin User' }}</p>
                            <p class="text-white/60 text-xs">{{ formatRole(userRole) }}</p>
                        </div>
                    </Link>

                    <Link :href="route('logout')" method="post" as="button" class="flex items-center gap-2 text-white/80 hover:text-white text-sm mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                         <span>Sign Out</span>
                    </Link>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-60 transition-all duration-300 w-full min-w-0 overflow-x-hidden">
            <!-- Top Header Bar -->
            <header class="sticky top-0 z-40 bg-white shadow-md">
                <div class="flex items-center justify-between h-14 px-4 sm:px-6">
                    <div class="flex items-center gap-4">
                        <!-- Mobile Hamburger -->
                        <button @click="showMobileSidebar = !showMobileSidebar" class="lg:hidden text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        </button>
                        
                        <slot name="header" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="hidden sm:inline text-xs text-gray-400">{{ new Date().toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' }) }}</span>
                        
                        <!-- Header Profile with Dropdown -->
                        <div class="relative pl-4 border-l border-gray-200">
                             <button @click.stop="toggleHeaderMenu" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#1A8CBA] to-[#147099] text-white flex items-center justify-center font-medium text-sm shadow-md">
                                    {{ user?.name?.charAt(0) || 'U' }}
                                </div>
                            </button>

                            <!-- Header Dropdown Menu -->
                            <div v-if="showHeaderMenu" class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-2xl overflow-hidden z-50" @click.stop>
                                <Link href="/profile" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="font-medium">My Profile</span>
                                </Link>
                                <div class="border-t border-gray-100"></div>
                                <Link :href="route('logout')" method="post" as="button" class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span class="font-medium">Sign Out</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-3 sm:p-6 pb-20 sm:pb-6">
                <slot />
            </main>
        </div>
    </div>
</template>
