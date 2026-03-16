<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <Head title="Enlist Personnel" />

    <div class="min-h-screen bg-[#0f172a] flex items-center justify-center p-6 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -right-[10%] w-[40%] h-[40%] bg-indigo-500/10 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[10%] -left-[10%] w-[40%] h-[40%] bg-blue-500/10 rounded-full blur-[120px]"></div>
        </div>

        <div class="w-full max-w-md relative z-10">
        

            <!-- Register Card -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] p-8 sm:p-10 shadow-2xl shadow-black/50 overflow-hidden relative group">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent opacity-50"></div>
                
                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Name Field -->
                    <div>
                        <label for="name" class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Subject Ident</label>
                        <div class="relative group/field">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within/field:text-indigo-400 text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input
                                id="name"
                                type="text"
                                v-model="form.name"
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl text-white font-bold py-3.5 pl-12 pr-5 text-sm shadow-inner placeholder-slate-700 block transition-all caret-white disabled:opacity-50"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Full name..."
                            />
                        </div>
                        <InputError class="mt-1.5 text-[10px] font-bold px-2" :message="form.errors.name" />
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Credential Ident</label>
                        <div class="relative group/field">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within/field:text-indigo-400 text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl text-white font-bold py-3.5 pl-12 pr-5 text-sm shadow-inner placeholder-slate-700 block transition-all caret-white disabled:opacity-50"
                                required
                                autocomplete="username"
                                placeholder="subject@aotm.ai"
                            />
                        </div>
                        <InputError class="mt-1.5 text-[10px] font-bold px-2" :message="form.errors.email" />
                    </div>

                    <!-- Password Fields -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Cipher</label>
                            <input
                                id="password"
                                type="password"
                                v-model="form.password"
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl text-white font-bold py-3.5 px-5 text-sm shadow-inner placeholder-slate-700 block transition-all caret-white disabled:opacity-50"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            />
                            <InputError class="mt-1.5 text-[10px] font-bold px-2" :message="form.errors.password" />
                        </div>
                        <div>
                            <label for="password_confirmation" class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Verify Cipher</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                v-model="form.password_confirmation"
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl text-white font-bold py-3.5 px-5 text-sm shadow-inner placeholder-slate-700 block transition-all caret-white disabled:opacity-50"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            />
                            <InputError class="mt-1.5 text-[10px] font-bold px-2" :message="form.errors.password_confirmation" />
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-600/20 uppercase tracking-[0.3em] text-xs disabled:opacity-50 active:scale-95 flex items-center justify-center gap-3 group/btn mt-4"
                        :disabled="form.processing"
                    >
                        <span v-if="form.processing" class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
                        <span v-else>Register Personnel</span>
                        <svg class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                    
                    <div class="text-center pt-2">
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                            Already Authorized? 
                            <Link :href="route('login')" class="text-indigo-500 hover:text-indigo-400 transition-colors ml-1">Login</Link>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8">
                <p class="text-[9px] font-black text-slate-600 uppercase tracking-[0.4em]">Secure Neural Link Established</p>
            </div>
        </div>
    </div>
</template>
