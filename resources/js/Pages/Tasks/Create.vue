<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

defineProps<{
    users: Array<{ id: number, name: string }>
}>();

const page = usePage();
const isAdmin = page.props.auth.user.role === 'admin';

const form = useForm({
    title: '',
    description: '',
    priority: 'medium',
    status: 'pending',
    due_date: '',
    assigned_to: isAdmin ? '' : page.props.auth.user.id,
});

const submit = () => {
    form.post(route('tasks.store'), {
        preserveScroll: true,
    });
};

const priorities = ['low', 'medium', 'high'];
</script>

<template>
    <Head title="Initialize Assignment" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4 w-full">
                <div class="min-w-0">
                    <h2 class="text-lg sm:text-2xl font-black text-white tracking-tight leading-none truncate">New Directive</h2>
                    <p class="text-slate-400 text-[9px] sm:text-xs shadow-sm mt-1 truncate">Initialize parameters</p>
                </div>
                <Link :href="route('tasks.index')" class="bg-slate-800 border border-slate-700 text-slate-300 hover:text-white font-black py-2 px-3 sm:px-4 rounded-xl transition shadow-lg text-[10px] sm:text-xs shrink-0">
                    Pipeline
                </Link>
            </div>
        </template>

        <div class="max-w-3xl mx-auto pb-10">
            <form @submit.prevent="submit" class="bg-[#1e293b] p-6 rounded-3xl border border-white/5 shadow-xl space-y-6 relative overflow-hidden">
                <!-- Visual Decoration -->
                <div class="absolute -top-10 -right-10 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl"></div>

                <div class="space-y-5 relative z-10">
                    <div>
                        <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Title</label>
                        <input 
                            type="text" 
                            v-model="form.title" 
                            placeholder="Directive name..."
                            class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500 focus:ring-0 rounded-xl text-white font-black py-3 px-5 text-lg shadow-inner placeholder-slate-700 block transition-all"
                            required
                        >
                        <div v-if="form.errors.title" class="text-rose-500 text-[10px] mt-1 font-bold px-2">{{ form.errors.title }}</div>
                    </div>

                    <div>
                        <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Core Briefing</label>
                        <textarea 
                            v-model="form.description" 
                            rows="3" 
                            placeholder="Operational details..."
                            class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500 focus:ring-0 rounded-2xl text-slate-300 font-bold py-4 px-5 leading-relaxed text-sm shadow-inner placeholder-slate-700 block transition-all"
                        ></textarea>
                        <div v-if="form.errors.description" class="text-rose-500 text-[10px] mt-1 font-bold px-2">{{ form.errors.description }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                    <!-- Global Priority -->
                    <div>
                        <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4 block pl-2">Priority</label>
                        <div class="flex flex-wrap gap-2">
                            <button 
                                v-for="p in priorities" 
                                :key="p" 
                                type="button"
                                @click="form.priority = p"
                                :class="[form.priority === p ? 'bg-indigo-600 text-white shadow-indigo-500/30 font-black' : 'bg-slate-900/30 text-slate-500 border-slate-800 hover:bg-slate-800 hover:text-slate-300 font-bold']"
                                class="flex-1 py-2.5 rounded-xl border text-[9px] uppercase tracking-widest transition-all duration-300 shadow-md active:scale-95"
                            >
                                {{ p }}
                            </button>
                        </div>
                    </div>

                    <!-- Target Deadline -->
                    <div>
                        <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4 block pl-2">Deadline</label>
                        <div class="relative">
                            <input 
                                type="date" 
                                v-model="form.due_date"
                                class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500 focus:ring-0 rounded-xl text-white font-black py-2.5 px-4 shadow-inner block appearance-none text-xs"
                            >
                        </div>
                    </div>
                </div>

                <!-- Assignment Liaison -->
                <div v-if="isAdmin" class="relative z-10">
                    <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 block pl-2">Liaison</label>
                    <div class="relative">
                        <select 
                            v-model="form.assigned_to"
                            class="w-full bg-slate-900/50 border-transparent focus:border-indigo-500 focus:ring-0 rounded-xl text-white font-black py-3 px-5 shadow-inner appearance-none transition-all block text-xs"
                            required
                        >
                            <option value="" disabled>Select Personnel...</option>
                            <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
                        </select>
                    </div>
                </div>

                <!-- Submission Logic -->
                <div class="pt-6 flex flex-col items-center relative z-10">
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="w-full max-w-xs bg-indigo-600 hover:bg-indigo-500 text-white font-black py-3.5 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-600/30 uppercase tracking-[0.3em] text-[10px] disabled:opacity-50 active:scale-95"
                    >
                        {{ form.processing ? 'Syncing...' : 'Initialize' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
