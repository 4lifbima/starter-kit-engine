<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { Chart, registerables } from 'chart.js';
import { 
    Users, ArrowUp, DollarSign, ShoppingCart, ArrowDown, Server, MoreVertical 
} from 'lucide-vue-next';

Chart.register(...registerables);

const props = defineProps({
    stats: Object,
    recentUsers: Array
});

onMounted(() => {
    // Revenue Chart
    const revenueChartEl = document.getElementById('revenueChart');
    if (revenueChartEl) {
        const ctxRevenue = revenueChartEl.getContext('2d');
        const gradientRevenue = ctxRevenue.createLinearGradient(0, 0, 0, 400);
        gradientRevenue.addColorStop(0, 'rgba(179, 2, 2, 0.2)');
        gradientRevenue.addColorStop(1, 'rgba(179, 2, 2, 0)');

        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
                datasets: [{
                    label: 'Revenue',
                    data: [30, 45, 35, 60, 55, 85, 80, 95, 110],
                    borderColor: '#b30202',
                    backgroundColor: gradientRevenue,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#b30202',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f3f4f6' },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif" } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif" } }
                    }
                }
            }
        });
    }

    // Traffic Chart
    const trafficChartEl = document.getElementById('trafficChart');
    if (trafficChartEl) {
        const ctxTraffic = trafficChartEl.getContext('2d');
        new Chart(ctxTraffic, {
            type: 'doughnut',
            data: {
                labels: ['Direct', 'Social', 'Referral'],
                datasets: [{
                    data: [45, 32, 23],
                    backgroundColor: [
                        '#b30202',
                        '#1f2937',
                        '#d1d5db'
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>

<template>
    <Head title="Dashboard" />

    <AdminLayout>
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Stat Card 1 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                        <Users class="w-6 h-6" />
                    </div>
                    <span class="flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                        <ArrowUp class="w-3 h-3 mr-1" /> {{ stats.growth }}%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Total Users</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.total_users }}</p>
            </div>

            <!-- Stat Card 2 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-brand-50 text-brand rounded-xl">
                        <DollarSign class="w-6 h-6" />
                    </div>
                    <span class="flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                        <ArrowUp class="w-3 h-3 mr-1" /> 8.2%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Total Revenue</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">${{ stats.revenue.toLocaleString() }}</p>
            </div>

            <!-- Stat Card 3 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                        <ShoppingCart class="w-6 h-6" />
                    </div>
                    <span class="flex items-center text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-full">
                        <ArrowDown class="w-3 h-3 mr-1" /> 2.1%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Orders</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.orders }}</p>
            </div>

            <!-- Stat Card 4 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                        <Server class="w-6 h-6" />
                    </div>
                    <span class="flex items-center text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                        Stable
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Server Usage</h3>
                <p class="text-2xl font-bold text-gray-900 mt-1">24%</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Main Chart -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-900">Revenue Overview</h3>
                    <select class="text-sm border-gray-200 rounded-lg text-gray-500 focus:ring-brand focus:border-brand p-1">
                        <option>This Year</option>
                        <option>Last Year</option>
                    </select>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Side Chart / List -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Traffic Source</h3>
                <div class="relative h-48 w-full mb-6 flex justify-center">
                    <canvas id="trafficChart"></canvas>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-brand"></span>
                            <span class="text-gray-600">Direct</span>
                        </div>
                        <span class="font-bold text-gray-900">45%</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-gray-800"></span>
                            <span class="text-gray-600">Social</span>
                        </div>
                        <span class="font-bold text-gray-900">32%</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-gray-300"></span>
                            <span class="text-gray-600">Referral</span>
                        </div>
                        <span class="font-bold text-gray-900">23%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions Table -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Recent Users</h3>
                <button class="text-sm text-brand font-medium hover:text-brand-dark">View All</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Join Date</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="user in recentUsers" :key="user.id" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img :src="user.avatar" class="w-8 h-8 rounded-full bg-gray-200" :alt="user.name">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ user.name }}</p>
                                        <p class="text-xs text-gray-500">{{ user.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 capitalize">{{ user.role }}</td>
                            <td class="px-6 py-4">
                                <span 
                                    class="px-2 py-1 rounded-full text-xs font-bold"
                                    :class="{
                                        'bg-green-100 text-green-700': user.status === 'active',
                                        'bg-red-100 text-red-700': user.status === 'inactive'
                                    }"
                                >
                                    {{ user.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ user.created_at }}</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-gray-400 hover:text-gray-600"><MoreVertical class="w-4 h-4" /></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
