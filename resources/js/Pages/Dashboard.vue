<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Bar, Doughnut } from 'vue-chartjs';
import { 
    Chart as ChartJS, 
    Title, 
    Tooltip, 
    Legend, 
    BarElement, 
    CategoryScale, 
    LinearScale, 
    ArcElement 
} from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement);

const props = defineProps<{
    analytics: {
        total_tasks: number,
        completed_tasks: number,
        in_progress_tasks: number,
        pending_tasks: number,
        high_priority_tasks: number,
        monthly_completion: {
            labels: string[],
            data: number[]
        }
    }
}>();

const doughnutData = {
    labels: ['Completed', 'In Progress', 'Pending'],
    datasets: [{
        data: [props.analytics.completed_tasks, props.analytics.in_progress_tasks, props.analytics.pending_tasks],
        backgroundColor: ['#10b981', '#8b5cf6', '#f59e0b'],
        borderWidth: 0,
        hoverOffset: 4
    }]
};

const barData = {
    labels: props.analytics.monthly_completion.labels,
    datasets: [{
        label: 'Tasks Completed',
        data: props.analytics.monthly_completion.data,
        backgroundColor: '#10b981',
        borderRadius: 8,
    }]
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false }
    },
    scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8' } },
        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
    }
};

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
        legend: { display: false }
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-2xl font-black text-white tracking-tight">Project Dashboard</h2>
                <p class="text-slate-400 text-xs mt-0.5">AI-assisted task insights and analytics</p>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Stat Cards -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="group p-4 bg-[#1e293b] rounded-2xl border border-white/5 hover:border-indigo-500/50 transition-all duration-300 shadow-lg relative overflow-hidden">
                    <div class="text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] mb-2">Total</div>
                    <div class="text-2xl font-black text-white mb-0.5">{{ analytics.total_tasks }}</div>
                    <div class="text-indigo-400 text-[8px] font-bold">+12%</div>
                </div>

                <div class="group p-4 bg-[#1e293b] rounded-2xl border border-white/5 hover:border-purple-500/50 transition-all duration-300 shadow-lg relative overflow-hidden">
                    <div class="text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] mb-2">In Progress</div>
                    <div class="text-2xl font-black text-white mb-0.5">{{ analytics.in_progress_tasks }}</div>
                    <div class="text-purple-400 text-[8px] font-bold">Operational</div>
                </div>

                <div class="group p-4 bg-[#1e293b] rounded-2xl border border-white/5 hover:border-emerald-500/50 transition-all duration-300 shadow-lg relative overflow-hidden">
                    <div class="text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] mb-2">Completed</div>
                    <div class="text-2xl font-black text-white mb-0.5">{{ analytics.completed_tasks }}</div>
                    <div class="text-emerald-400 text-[8px] font-bold">Finished</div>
                </div>

                <div class="group p-4 bg-[#1e293b] rounded-2xl border border-white/5 hover:border-amber-500/50 transition-all duration-300 shadow-lg relative overflow-hidden">
                    <div class="text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] mb-2">Pending</div>
                    <div class="text-2xl font-black text-white mb-0.5">{{ analytics.pending_tasks }}</div>
                    <div class="text-amber-400 text-[8px] font-bold">Queued</div>
                </div>

                <div class="group p-4 bg-[#1e293b] rounded-2xl border border-white/5 hover:border-rose-500/50 transition-all duration-300 shadow-lg relative overflow-hidden">
                    <div class="text-slate-400 text-[9px] font-black uppercase tracking-[0.2em] mb-2">Critical</div>
                    <div class="text-2xl font-black text-white mb-0.5">{{ analytics.high_priority_tasks }}</div>
                    <div class="text-rose-400 text-[8px] font-bold">Priority</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Activity Chart -->
                <div class="lg:col-span-2 bg-[#1e293b] p-6 rounded-2xl shadow-xl border border-white/5">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-black text-white">Monthly Performance</h3>
                            <p class="text-slate-400 text-xs">Tasks completed across the timeline</p>
                        </div>
                        <div class="h-8 w-8 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                            </svg>
                        </div>
                    </div>
                    <div class="h-[250px]">
                        <Bar :data="barData" :options="chartOptions" />
                    </div>
                </div>

                <!-- Status Distribution -->
                <div class="bg-[#1e293b] p-6 rounded-2xl shadow-xl border border-white/5 flex flex-col">
                    <h3 class="text-lg font-black text-white mb-1">Task Allocation</h3>
                    <p class="text-slate-400 text-xs mb-6">Status distribution overview</p>
                    
                    <div class="flex-1 relative min-h-[200px] flex items-center justify-center">
                        <Doughnut :data="doughnutData" :options="doughnutOptions" />
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-3xl font-black text-white">{{ Math.round((analytics.completed_tasks / (analytics.total_tasks || 1)) * 100) }}%</span>
                            <span class="text-slate-500 text-[8px] uppercase font-bold tracking-widest">Efficiency</span>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-bold text-slate-300">Completed</span>
                            </div>
                            <span class="text-xs font-black text-white">{{ analytics.completed_tasks }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span>
                                <span class="text-xs font-bold text-slate-300">In Progress</span>
                            </div>
                            <span class="text-xs font-black text-white">{{ analytics.in_progress_tasks }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                <span class="text-xs font-bold text-slate-300">Pending</span>
                            </div>
                            <span class="text-xs font-black text-white">{{ analytics.pending_tasks }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="flex flex-wrap gap-3 pt-2">
                <Link :href="route('tasks.index')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 px-6 rounded-xl transition hover:-translate-y-1 shadow-lg shadow-indigo-500/20 text-xs active:translate-y-0">
                    Explore Tasks List
                </Link>
                <Link :href="route('tasks.create')" class="bg-slate-800 border border-slate-700 text-white hover:bg-slate-700 font-black py-3 px-6 rounded-xl transition hover:-translate-y-1 shadow-lg text-xs active:translate-y-0">
                    New Assignment
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
