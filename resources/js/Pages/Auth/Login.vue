<script setup lang="ts">
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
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

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <Head title="Access Directive" />

    <div class="min-h-screen bg-[#0f172a] flex items-center justify-center p-6 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-indigo-500/10 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-blue-500/10 rounded-full blur-[120px]"></div>
        </div>

        <div class="w-full max-w-md relative z-10">
         

            <!-- Login Card -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] p-8 sm:p-10 shadow-2xl shadow-black/50 overflow-hidden relative group">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent opacity-50"></div>
                
                <div v-if="status" class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 text-xs font-black text-center uppercase tracking-widest">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-3 block pl-2">Credential Ident</label>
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
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl text-white font-bold py-4 pl-12 pr-5 text-sm shadow-inner placeholder-slate-700 block transition-all caret-white disabled:opacity-50"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="commander@aotm.ai"
                            />
                        </div>
                        <InputError class="mt-2 text-[10px] font-bold px-2" :message="form.errors.email" />
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-3 px-2">
                            <label for="password" class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em]">Security Key</label>
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-[9px] font-black text-indigo-500 hover:text-indigo-400 uppercase tracking-widest transition-colors"
                            >
                                Recover
                            </Link>
                        </div>
                        <div class="relative group/field">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within/field:text-indigo-400 text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input
                                id="password"
                                type="password"
                                v-model="form.password"
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl text-white font-bold py-4 pl-12 pr-5 text-sm shadow-inner placeholder-slate-700 block transition-all caret-white disabled:opacity-50"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                            />
                        </div>
                        <InputError class="mt-2 text-[10px] font-bold px-2" :message="form.errors.password" />
                    </div>

                    <!-- Remember & Action -->
                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center cursor-pointer group/check">
                            <div class="relative flex items-center">
                                <input type="checkbox" v-model="form.remember" class="peer sr-only" />
                                <div class="w-5 h-5 bg-slate-900/80 border border-white/5 rounded-md peer-checked:bg-indigo-600 peer-checked:border-indigo-500 transition-all flex items-center justify-center group-hover/check:border-indigo-500/50">
                                    <svg class="w-3 h-3 text-white scale-0 peer-checked:scale-100 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="ms-3 text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover/check:text-slate-300 transition-colors">Persistent Access</span>
                            </div>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-600/20 uppercase tracking-[0.3em] text-xs disabled:opacity-50 active:scale-95 flex items-center justify-center gap-3 group/btn"
                        :disabled="form.processing"
                    >
                        <span v-if="form.processing" class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></span>
                        <span v-else>{{ form.processing ? 'Authorizing...' : 'Initialize Session' }}</span>
                        <svg class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                    
                    <div class="text-center pt-2">
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                            New Personnel? 
                            <Link :href="route('register')" class="text-indigo-500 hover:text-indigo-400 transition-colors ml-1">Request Account</Link>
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
