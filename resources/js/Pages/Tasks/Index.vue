<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps<{
    tasks: { data: any[], links: any[], meta: any }
    filters: any
}>();

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

const priorityColor = (priority: string) => {
    if (priority === 'high') return 'bg-rose-500/10 text-rose-500 border-rose-500/20';
    if (priority === 'medium') return 'bg-amber-500/10 text-amber-500 border-amber-500/20';
    return 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20';
};

const statusColor = (status: string) => {
    const base = 'px-2 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider shadow-md border border-white/5';
    if (status === 'completed') return `${base} bg-emerald-500 text-white shadow-emerald-500/20`;
    if (status === 'in_progress') return `${base} bg-violet-500 text-white shadow-violet-500/20`;
    if (status === 'pending') return `${base} bg-amber-500 text-white shadow-amber-500/20`;
    return `${base} bg-slate-700 text-slate-300 shadow-slate-900/50`;
};

const filter = debounce(() => {
    router.get(route('tasks.index'), { 
        search: search.value,
        status: status.value 
    }, { preserveState: true, replace: true });
}, 300);

watch([search, status], filter);
</script>

<template>
    <Head title="Task Assignments" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4 w-full">
                <div class="min-w-0">
                    <h2 class="text-lg sm:text-2xl font-black text-white tracking-tight leading-none truncate">Assignments</h2>
                    <p class="text-slate-400 text-[9px] sm:text-xs shadow-sm mt-1 truncate">Operational pipeline</p>
                </div>
                <Link :href="route('tasks.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2 px-3 sm:px-5 rounded-xl transition hover:-translate-y-0.5 shadow-lg shadow-indigo-500/20 flex items-center gap-2 text-[10px] sm:text-xs shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    <span class="hidden xs:inline">New Task</span>
                    <span class="xs:hidden">New</span>
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Filter Bar -->
            <div class="flex flex-wrap items-center gap-2 bg-[#1e293b] p-2 rounded-2xl border border-white/5 shadow-xl">
                <div class="relative flex-1 min-w-[150px]">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input v-model="search" type="text" placeholder="Search tasks..." class="block w-full pl-9 pr-3 py-1.5 bg-slate-900/50 border-transparent focus:border-indigo-500 focus:ring-0 rounded-xl text-[11px] text-white font-bold placeholder-slate-500 shadow-inner caret-white">
                </div>
                
                <select v-model="status" class="bg-slate-900/50 border-transparent focus:border-indigo-500 focus:ring-0 rounded-xl text-slate-300 font-bold py-1.5 pl-2 pr-7 min-w-[100px] text-[11px] appearance-none cursor-pointer">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <!-- Task Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="task in tasks.data" :key="task.id" class="group bg-[#1e293b] rounded-3xl border border-white/5 hover:border-indigo-500/30 transition-all duration-300 shadow-lg overflow-hidden flex flex-col hover:-translate-y-1">
                    <div class="p-5 pb-3">
                        <div class="flex items-center justify-between mb-4">
                            <span :class="statusColor(task.status)">
                                {{ task.status === 'in_progress' ? 'In Progress' : (task.status === 'completed' ? 'Completed' : 'Pending') }}
                            </span>
                            <div class="flex -space-x-1.5">
                                <div class="w-6 h-6 rounded-full bg-slate-800 border border-[#1e293b] flex items-center justify-center text-[9px] font-bold text-slate-400">
                                    {{ task.assignee?.name.charAt(0) || '?' }}
                                </div>
                            </div>
                        </div>

                        <h3 class="text-base font-black text-white mb-2 group-hover:text-indigo-400 transition-colors line-clamp-1">
                            {{ task.title }}
                        </h3>
                        
                        <div class="flex items-center gap-2 mb-3">
                             <span :class="priorityColor(task.priority)" class="px-2 py-0.5 rounded-md text-[9px] font-bold border uppercase tracking-tight">
                                {{ task.priority }}
                            </span>
                            <span v-if="task.ai_priority" class="bg-indigo-500/20 text-indigo-400 px-2 py-0.5 rounded-md text-[9px] font-bold border border-indigo-500/20 uppercase">
                                AI: {{ task.ai_priority }}
                            </span>
                        </div>

                        <p class="text-slate-400 text-xs line-clamp-2 min-h-[32px] leading-relaxed">
                            {{ task.description || 'No description provided.' }}
                        </p>
                    </div>

                    <div class="px-5 mt-auto py-4 border-t border-white/5 bg-slate-900/10 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Due Date</span>
                            <span class="text-[10px] font-bold text-slate-300">{{ task.due_date || 'No Limit' }}</span>
                        </div>
                        <div class="flex gap-2">
                            <Link :href="route('tasks.edit', task.id)" class="p-2 rounded-lg bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 transition-all border border-slate-700/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </Link>
                            <Link :href="route('tasks.show', task.id)" class="px-3.5 py-2 rounded-lg bg-indigo-600/10 text-indigo-400 font-black text-[10px] hover:bg-indigo-600 hover:text-white transition-all shadow-md border border-indigo-500/20 uppercase tracking-wider">
                                View
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="tasks.meta && tasks.meta.last_page > 1" class="flex justify-center mt-8 pb-4">
                 <!-- Pagination logic if needed -->
            </div>

            <!-- Empty State -->
            <div v-if="tasks.data.length === 0" class="flex flex-col items-center justify-center py-12 bg-[#1e293b] rounded-3xl border border-dashed border-slate-700">
                <div class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center text-slate-600 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.513 13H4" />
                    </svg>
                </div>
                <h3 class="text-lg font-black text-white">No Assignments Found</h3>
                <p class="text-slate-500 text-xs mt-1">Try adjusting your filters.</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
