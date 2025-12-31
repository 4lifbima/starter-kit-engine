<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { 
    Plus, Search, Edit2, Trash2, ArrowUp, ArrowDown, Clock 
} from 'lucide-vue-next';
import Pagination from '@/Components/Pagination.vue';
import Modal from '@/Components/Modal.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { debounce } from 'lodash';

const props = defineProps({
    transactions: Object,
    stats: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const typeFilter = ref(props.filters?.type || '');
const statusFilter = ref(props.filters?.status || '');

const isDeleteModalOpen = ref(false);
const txToDelete = ref(null);

// Debounced search
const applyFilters = debounce(() => {
    router.get(route('transactions.index'), {
        search: search.value || undefined,
        type: typeFilter.value || undefined,
        status: statusFilter.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, typeFilter, statusFilter], applyFilters);

const confirmDelete = (tx) => {
    txToDelete.value = tx;
    isDeleteModalOpen.value = true;
};

const deleteTx = () => {
    router.delete(route('transactions.destroy', txToDelete.value.id), {
        onSuccess: () => {
            isDeleteModalOpen.value = false;
            txToDelete.value = null;
        },
    });
};

const formatCurrency = (val) => {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(val);
};
</script>

<template>
    <Head title="Transactions" />

    <AdminLayout>
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                        <ArrowUp class="w-6 h-6" />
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
                        <ArrowDown class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Expense</p>
                        <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(stats.total_expense) }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                        <Clock class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Header -->
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Transactions</h2>
                <p class="text-gray-500 text-sm">Manage all income and expense records.</p>
            </div>
            <Link 
                :href="route('transactions.create')"
                class="px-5 py-2.5 bg-brand hover:bg-brand-dark text-white rounded-xl font-bold flex items-center gap-2 transform active:scale-95 transition-all shadow-glow"
            >
                <Plus class="w-5 h-5" />
                New Transaction
            </Link>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input 
                        v-model="search"
                        type="text" 
                        placeholder="Search by invoice..." 
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 focus:border-brand focus:ring-brand text-sm"
                    >
                </div>
                <select 
                    v-model="typeFilter"
                    class="rounded-xl border-gray-200 focus:border-brand focus:ring-brand py-2.5 min-w-[130px] text-sm"
                >
                    <option value="">All Types</option>
                    <option value="income">Income</option>
                    <option value="expense">Expense</option>
                </select>
                <select 
                    v-model="statusFilter"
                    class="rounded-xl border-gray-200 focus:border-brand focus:ring-brand py-2.5 min-w-[130px] text-sm"
                >
                    <option value="">All Status</option>
                    <option value="completed">Completed</option>
                    <option value="pending">Pending</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Invoice</th>
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="tx in transactions.data" :key="tx.id" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs font-bold text-gray-900">{{ tx.invoice }}</td>
                            <td class="px-6 py-4">{{ tx.user }}</td>
                            <td class="px-6 py-4">
                                <span 
                                    class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase"
                                    :class="{
                                        'bg-green-50 text-green-700': tx.type === 'income',
                                        'bg-red-50 text-red-700': tx.type === 'expense'
                                    }"
                                >
                                    {{ tx.type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ tx.category || '-' }}</td>
                            <td class="px-6 py-4 font-bold" :class="tx.type === 'income' ? 'text-green-600' : 'text-red-600'">
                                {{ tx.type === 'income' ? '+' : '-' }}{{ formatCurrency(tx.amount) }}
                            </td>
                            <td class="px-6 py-4">
                                <span 
                                    class="px-2.5 py-1 rounded-full text-xs font-bold border"
                                    :class="{
                                        'bg-green-50 text-green-700 border-green-100': tx.status === 'completed',
                                        'bg-amber-50 text-amber-700 border-amber-100': tx.status === 'pending',
                                        'bg-red-50 text-red-700 border-red-100': tx.status === 'failed'
                                    }"
                                >
                                    {{ tx.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ tx.created_at }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <Link :href="route('transactions.edit', tx.id)" class="p-2 text-gray-400 hover:text-brand hover:bg-brand-50 rounded-lg transition-colors">
                                        <Edit2 class="w-4 h-4" />
                                    </Link>
                                    <button @click="confirmDelete(tx)" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="transactions.data.length === 0">
                            <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                                No transactions found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <p class="text-sm text-gray-500">Showing {{ transactions.data.length }} of {{ transactions.total }} transactions</p>
                <Pagination :links="transactions.links" />
            </div>
        </div>

        <!-- Delete Modal -->
        <Modal :show="isDeleteModalOpen" @close="isDeleteModalOpen = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Delete Transaction?</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Are you sure you want to delete <span class="font-bold">{{ txToDelete?.invoice }}</span>? This action cannot be undone.
                </p>
                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="isDeleteModalOpen = false"> Cancel </SecondaryButton>
                    <DangerButton class="ms-3" @click="deleteTx"> Delete </DangerButton>
                </div>
            </div>
        </Modal>
    </AdminLayout>
</template>
