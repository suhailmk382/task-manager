<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    task: { data: any }
}>();

const t = props.task.data;

const priorityColor = (priority: string) => {
    if (priority === 'high') return 'bg-rose-500/10 text-rose-500 border-rose-500/20';
    if (priority === 'medium') return 'bg-amber-500/10 text-amber-500 border-amber-500/20';
    return 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20';
};

const statusColor = (status: string) => {
    return 'px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest shadow-md border border-slate-700 bg-slate-800 text-slate-200 appearance-none cursor-pointer transition-all duration-200 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/50';
};

const updateStatus = (newStatus: string) => {
    router.patch(route('tasks.updateStatus', t.id), {
        status: newStatus
    }, {
        preserveScroll: true,
    });
};

const aiSummary = ref(t.ai_summary);
const aiPriority = ref(t.ai_priority);
const loadingAi = ref(false);

const fetchAiSummary = async () => {
    loadingAi.value = true;
    try {
        const response = await fetch(route('tasks.aiSummary', t.id), {
            headers: {
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        aiSummary.value = data.ai_summary;
        aiPriority.value = data.ai_priority;
    } catch (e) {
        console.error("Failed to fetch AI summary", e);
    } finally {
        loadingAi.value = false;
    }
};

const destroyTask = () => {
    if (confirm('Are you sure you want to delete this task?')) {
        router.delete(route('tasks.destroy', t.id));
    }
};

</script>

<template>
    <Head :title="t.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4 w-full">
                <div class="min-w-0">
                    <h2 class="text-lg sm:text-2xl font-black text-white tracking-tight leading-none truncate">Analysis</h2>
                    <p class="text-slate-400 text-[9px] sm:text-xs shadow-sm mt-1 truncate">AI-driven insights</p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <Link :href="route('tasks.index')" class="bg-slate-800 border border-slate-700 text-slate-300 hover:text-white font-black py-2 px-3 sm:px-4 rounded-xl transition shadow-lg text-[10px] sm:text-xs">
                        Back
                    </Link>
                    <Link :href="route('tasks.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2 px-3 sm:px-4 rounded-xl transition shadow-lg shadow-indigo-500/20 text-[10px] sm:text-xs">
                        + New
                    </Link>
                </div>
            </div>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-10">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Task Base Card -->
                <div class="bg-[#1e293b] p-6 rounded-3xl border border-white/5 shadow-xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center gap-3 mb-6">
                            <select 
                                :value="t.status" 
                                @change="updateStatus(($event.target as HTMLSelectElement).value)"
                                :class="statusColor(t.status)"
                            >
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                            <span :class="priorityColor(t.priority)" class="px-2 py-1 rounded-lg text-[8px] font-black border uppercase tracking-widest leading-none">
                                {{ t.priority }}
                            </span>
                        </div>

                        <h1 class="text-2xl font-black text-white mb-6 leading-tight">{{ t.title }}</h1>
                        
                        <div class="space-y-3">
                            <h3 class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em]">Operational Description</h3>
                            <p class="text-slate-300 leading-relaxed text-sm whitespace-pre-wrap bg-slate-900/40 p-5 rounded-2xl border border-slate-800/50">
                                {{ t.description || 'No operational data provided.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- AI INTELLIGENCE CARD -->
                <div class="bg-gradient-to-br from-indigo-600/20 via-indigo-900/10 to-purple-900/5 p-6 rounded-3xl border border-indigo-500/20 shadow-xl relative overflow-hidden group">
                    <div class="absolute -top-16 -right-16 w-48 h-48 bg-indigo-500/10 rounded-full blur-[60px] group-hover:bg-indigo-500/20 transition-all duration-700"></div>
                    
                    <div class="flex items-center justify-between mb-6 relative z-10">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-white tracking-tight leading-none">AI Summary</h3>
                                <p class="text-indigo-400/70 text-[9px] font-bold mt-1 uppercase tracking-tighter">Neural Engine v2.5</p>
                            </div>
                        </div>
                        <button 
                            @click="fetchAiSummary" 
                            :disabled="loadingAi"
                            class="flex items-center gap-1.5 bg-white text-indigo-950 px-4 py-2 rounded-xl font-black text-[10px] hover:bg-indigo-50 transition-all shadow-md disabled:opacity-50 active:scale-95 uppercase tracking-widest"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" :class="{'animate-spin': loadingAi}" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Sync
                        </button>
                    </div>

                    <div class="relative z-10 space-y-4">
                        <div class="bg-slate-950/40 p-6 rounded-2xl border border-white/5 shadow-inner">
                            <p v-if="aiSummary" class="text-indigo-100 text-sm leading-relaxed font-bold italic quote">
                                "{{ aiSummary }}"
                            </p>
                            <div v-else class="flex flex-col items-center py-4 text-slate-500 text-[10px] font-bold uppercase tracking-widest">
                                Pending Neural Processing...
                            </div>
                        </div>

                        <div v-if="aiPriority" class="flex items-center gap-3 bg-indigo-950/30 p-2.5 rounded-xl border border-indigo-500/10 w-fit">
                            <span class="text-[9px] font-black text-indigo-400 uppercase tracking-widest px-1">AI Suggestion:</span>
                            <span :class="priorityColor(aiPriority)" class="px-3 py-1 rounded-lg text-[9px] font-black border uppercase shadow-md leading-none">
                                {{ aiPriority }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Metadata Card -->
                <div class="bg-[#1e293b] p-5 rounded-3xl border border-white/5 shadow-xl">
                    <h3 class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mb-6">Metadata</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center text-slate-500 shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-[9px] font-black text-slate-500 uppercase mb-0.5">Liaison</div>
                                <div class="text-white font-black text-sm tracking-tight">{{ t.assignee?.name || 'Unassigned' }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center text-slate-500 shadow-md font-bold text-[10px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-[9px] font-black text-slate-500 uppercase mb-0.5">Deadline</div>
                                <div class="text-white font-black text-sm tracking-tight italic">{{ t.due_date || 'Ongoing' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
