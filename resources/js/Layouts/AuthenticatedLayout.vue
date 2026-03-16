<script setup lang="ts">
import { ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();
const user = page.props.auth.user;
const showFlash = ref(false);

watch(() => page.props.flash.success, (val) => {
    if (val) {
        showFlash.value = true;
        setTimeout(() => {
            showFlash.value = false;
        }, 5000);
    }
}, { immediate: true });
</script>

<template>
    <div class="min-h-screen bg-[#0f172a] text-slate-200 font-sans selection:bg-indigo-500 selection:text-white">
        <!-- Sidebar Wrapper -->
        <div class="flex h-screen overflow-hidden">
            
            <!-- Sidebar -->
            <aside class="hidden md:flex flex-col w-56 bg-[#1e293b] border-r border-slate-800/50 shadow-2xl transition-all duration-300 ease-in-out">
                <!-- User Profile Section -->
                <div class="p-4 border-b border-slate-800/50">
                    <div class="flex items-center gap-3 bg-slate-900/50 p-2.5 rounded-xl border border-slate-700/30">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-base shadow-lg">
                            {{ user.name.charAt(0) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-[11px] font-bold truncate text-white leading-tight">{{ user.name }}</div>
                            <div class="text-[8px] text-slate-400 uppercase tracking-widest font-black leading-none mt-0.5">{{ user.role || 'Member' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 px-2.5 py-4 space-y-0.5 overflow-y-auto custom-scrollbar">
                    <div class="text-[8px] uppercase tracking-[0.2em] font-black text-slate-500 px-2.5 mb-2">Main Menu</div>
                    
                    <Link :href="route('dashboard')" :class="[route().current('dashboard') ? 'bg-indigo-600 shadow-indigo-500/20 text-white' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-100']" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-all duration-200 group border border-transparent">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="font-bold text-[11px] tracking-wide">Dashboard</span>
                    </Link>

                    <Link :href="route('tasks.index')" :class="[route().current('tasks.*') ? 'bg-indigo-600 shadow-indigo-500/20 text-white' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-100']" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-all duration-200 group border border-transparent">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2H7a1 1 0 100-2h.01zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                        </svg>
                        <span class="font-bold text-[11px] tracking-wide">Tasks Pipeline</span>
                    </Link>


                </nav>

                <!-- Logout Area -->
                <div class="p-3">
                    <Link :href="route('logout')" method="post" as="button" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-slate-800/30 hover:bg-rose-500/10 text-slate-500 hover:text-rose-400 transition-all duration-200 border border-slate-700/50 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                        </svg>
                        <span class="font-bold text-[10px] uppercase tracking-wider">Log Out</span>
                    </Link>
                </div>
            </aside>

            <!-- Main Content Container -->
            <div class="flex-1 flex flex-col min-w-0 bg-[#0f172a] shadow-[inset_20px_0_40px_-20px_rgba(0,0,0,0.5)]">
                <!-- Top Navbar -->
                <header class="h-14 flex items-center justify-between px-4 border-b border-white/5 relative z-20 bg-[#0f172a]/80 backdrop-blur-xl">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="md:hidden shrink-0">
                            <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="p-1.5 rounded-lg bg-slate-800 text-slate-400 border border-slate-700/50 hover:bg-slate-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                                </svg>
                            </button>
                        </div>
                        <div class="flex-1 min-w-0">
                            <slot name="header" />
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button class="relative p-1.5 rounded-lg bg-slate-800/50 text-slate-400 hover:text-indigo-400 transition-colors border border-slate-700/50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-indigo-500 rounded-full border border-[2px] border-[#0f172a]"></span>
                        </button>
                        <Link :href="route('profile.edit')" class="hidden xs:flex items-center gap-2 p-0.5 pr-2.5 rounded-lg bg-slate-800/50 border border-slate-700/50 hover:bg-slate-800 transition-colors group">
                            <div class="h-6 w-6 rounded-md bg-indigo-600 flex items-center justify-center font-black text-[9px] text-white shadow-lg">
                                {{ user.name.charAt(0) }}
                            </div>
                            <span class="text-[10px] font-black text-slate-300 group-hover:text-white transition-colors truncate max-w-[60px]">{{ user.name }}</span>
                        </Link>
                    </div>
                </header>

                <!-- Page Content Body -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto custom-scrollbar p-5 relative">
                    <!-- Flash Messages -->
                    <transition 
                        enter-active-class="transform ease-out duration-300 transition"
                        enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                        enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
                        leave-active-class="transition ease-in duration-100"
                        leave-from-class="opacity-100"
                        leave-to-class="opacity-0"
                    >
                        <div v-if="showFlash && $page.props.flash.success" class="fixed top-20 right-5 z-[100] max-w-sm w-full bg-emerald-500 text-white p-4 rounded-2xl shadow-2xl flex items-center gap-3 border border-emerald-400/50 backdrop-blur-md">
                            <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-[11px] font-black uppercase tracking-wider leading-none">Success</p>
                                <p class="text-[10px] font-bold mt-1 opacity-90">{{ $page.props.flash.success }}</p>
                            </div>
                            <button @click="showFlash = false" class="text-white/50 hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </transition>

                    <slot />
                </main>
            </div>
        </div>

            <!-- Mobile Sidebar -->
            <transition
                enter-active-class="transition-transform ease-out duration-300"
                enter-from-class="-translate-x-full"
                enter-to-class="translate-x-0"
                leave-active-class="transition-transform ease-in duration-200"
                leave-from-class="translate-x-0"
                leave-to-class="-translate-x-full"
            >
                <aside v-show="showingNavigationDropdown" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#1e293b] border-r border-slate-800/50 shadow-2xl md:hidden">
                    <div class="h-full flex flex-col">
                        <!-- User Profile Section -->
                        <div class="p-4 border-b border-slate-800/50 flex items-center justify-between">
                            <div class="flex items-center gap-3 bg-slate-900/50 p-2.5 rounded-xl border border-slate-700/30">
                                <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-base shadow-lg">
                                    {{ user.name.charAt(0) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold truncate text-white leading-tight">{{ user.name }}</div>
                                    <div class="text-[8px] text-slate-400 uppercase tracking-widest font-black leading-none mt-0.5">{{ user.role || 'Member' }}</div>
                                </div>
                            </div>
                            <button @click="showingNavigationDropdown = false" class="p-2 text-slate-400 hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Navigation Links -->
                        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                            <div class="text-[8px] uppercase tracking-[0.2em] font-black text-slate-500 px-3 mb-3">Main Menu</div>
                            
                            <Link :href="route('dashboard')" @click="showingNavigationDropdown = false" :class="[route().current('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white']" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all font-bold text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                <span>Dashboard</span>
                            </Link>

                            <Link :href="route('tasks.index')" @click="showingNavigationDropdown = false" :class="[route().current('tasks.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white']" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all font-bold text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2H7a1 1 0 100-2h.01zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                                </svg>
                                <span>Tasks Pipeline</span>
                            </Link>
                        </nav>

                        <!-- Logout -->
                        <div class="p-4 border-t border-slate-800/50">
                            <Link :href="route('logout')" method="post" as="button" class="w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-slate-800/30 hover:bg-rose-500/10 text-slate-500 hover:text-rose-400 font-black text-xs uppercase tracking-widest transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Log Out
                            </Link>
                        </div>
                    </div>
                </aside>
            </transition>

            <!-- Sidebar Backdrop -->
            <transition
                enter-active-class="transition-opacity ease-linear duration-300"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition-opacity ease-linear duration-200"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-show="showingNavigationDropdown" @click="showingNavigationDropdown = false" class="fixed inset-0 z-40 bg-slate-950/80 backdrop-blur-sm md:hidden"></div>
            </transition>
    </div>
</template>

<style>
input, textarea {
    caret-color: #ffffff;
}
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #334155;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #475569;
}
</style>
