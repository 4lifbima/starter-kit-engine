<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { Chart, registerables } from 'chart.js';
import { 
    Users, DollarSign, TrendingUp, TrendingDown, Activity 
} from 'lucide-vue-next';

Chart.register(...registerables);

const props = defineProps({
    stats: Object,
    monthlyData: Array,
    topCategories: Array,
});

const formatCurrency = (val) => {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(val);
};

onMounted(() => {
    // Revenue Chart
    const revenueChartEl = document.getElementById('revenueChart');
    if (revenueChartEl) {
        const ctx = revenueChartEl.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: props.monthlyData.map(d => d.month),
                datasets: [
                    {
                        label: 'Income',
                        data: props.monthlyData.map(d => d.income),
                        backgroundColor: 'rgba(34, 197, 94, 0.8)',
                        borderRadius: 8,
                    },
                    {
                        label: 'Expense',
                        data: props.monthlyData.map(d => d.expense),
                        backgroundColor: 'rgba(239, 68, 68, 0.8)',
                        borderRadius: 8,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } },
                },
            },
        });
    }
});
</script>

<template>
    <Head title="Analytics" />

    <AdminLayout>
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Analytics</h2>
            <p class="text-gray-500 text-sm">Get insights into your business performance.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                        <Users class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total_users }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                        <TrendingUp class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Income</p>
                        <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(stats.total_income) }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-red-50 text-red-600 rounded-xl">
                        <TrendingDown class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Expense</p>
                        <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(stats.total_expense) }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-brand-50 text-brand rounded-xl">
                        <DollarSign class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Net Revenue</p>
                        <p class="text-2xl font-bold" :class="stats.net_revenue >= 0 ? 'text-green-600' : 'text-red-600'">{{ formatCurrency(stats.net_revenue) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Monthly Income vs Expense</h3>
                <div class="relative h-80 w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Top Categories</h3>
                <div class="space-y-4">
                    <div v-for="cat in topCategories" :key="cat.category" class="flex items-center justify-between">
                        <span class="text-gray-600">{{ cat.category || 'Uncategorized' }}</span>
                        <span class="font-bold text-gray-900">{{ formatCurrency(cat.total) }}</span>
                    </div>
                    <p v-if="topCategories.length === 0" class="text-gray-400 text-sm">No data available.</p>
                </div>
            </div>
        </div>

        <!-- Activity Summary -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
            <div class="flex items-center gap-4 mb-6">
                <Activity class="w-6 h-6 text-brand" />
                <h3 class="text-lg font-bold text-gray-900">Activity Summary</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-3xl font-bold text-gray-900">{{ stats.total_users }}</p>
                    <p class="text-sm text-gray-500">Registered Users</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-3xl font-bold text-gray-900">{{ stats.active_users }}</p>
                    <p class="text-sm text-gray-500">Active Users</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-3xl font-bold text-gray-900">{{ monthlyData.length }}</p>
                    <p class="text-sm text-gray-500">Months Analyzed</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
