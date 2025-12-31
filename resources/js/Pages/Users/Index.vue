<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { 
    Plus, Search, Edit2, Trash2, MoreVertical, Filter 
} from 'lucide-vue-next';
import Pagination from '@/Components/Pagination.vue';
import Modal from '@/Components/Modal.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { debounce } from 'lodash';

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const roleFilter = ref(props.filters?.role || '');
const statusFilter = ref(props.filters?.status || '');

const isDeleteModalOpen = ref(false);
const userToDelete = ref(null);

// Debounced search
const applyFilters = debounce(() => {
    router.get(route('users.index'), {
        search: search.value || undefined,
        role: roleFilter.value || undefined,
        status: statusFilter.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, roleFilter, statusFilter], applyFilters);

const confirmDelete = (user) => {
    userToDelete.value = user;
    isDeleteModalOpen.value = true;
};

const deleteUser = () => {
    router.delete(route('users.destroy', userToDelete.value.id), {
        onSuccess: () => {
            isDeleteModalOpen.value = false;
            userToDelete.value = null;
        },
    });
};

const getAvatarUrl = (user) => {
    if (user.foto_profile) {
        return `/storage/${user.foto_profile}`;
    }
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=b30202&color=fff`;
};
</script>

<template>
    <Head title="User Management" />

    <AdminLayout>
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">User Management</h2>
                <p class="text-gray-500 text-sm">Manage system users, roles, and status.</p>
            </div>
            <Link 
                :href="route('users.create')"
                class="px-5 py-2.5 bg-brand hover:bg-brand-dark text-white rounded-xl font-bold flex items-center gap-2 transform active:scale-95 transition-all shadow-glow"
            >
                <Plus class="w-5 h-5" />
                Add New User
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
                        placeholder="Search by name or email..." 
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 focus:border-brand focus:ring-brand text-sm"
                    >
                </div>
                <select 
                    v-model="roleFilter"
                    class="rounded-xl border-gray-200 focus:border-brand focus:ring-brand py-2.5 min-w-[140px] text-sm"
                >
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                    <option value="user">User</option>
                </select>
                <select 
                    v-model="statusFilter"
                    class="rounded-xl border-gray-200 focus:border-brand focus:ring-brand py-2.5 min-w-[140px] text-sm"
                >
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Joined</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img :src="getAvatarUrl(user)" :alt="user.name" class="w-10 h-10 rounded-full object-cover border-2 border-white shadow">
                                    <div>
                                        <div class="font-bold text-gray-900">{{ user.name }}</div>
                                        <div class="text-xs text-gray-500">{{ user.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span 
                                    class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase"
                                    :class="{
                                        'bg-purple-50 text-purple-700': user.role === 'admin',
                                        'bg-blue-50 text-blue-700': user.role === 'editor',
                                        'bg-gray-100 text-gray-700': user.role === 'user'
                                    }"
                                >
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span 
                                    class="px-2.5 py-1 rounded-full text-xs font-bold border"
                                    :class="{
                                        'bg-green-50 text-green-700 border-green-100': user.status === 'active',
                                        'bg-gray-100 text-gray-600 border-gray-200': user.status === 'inactive'
                                    }"
                                >
                                    {{ user.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ user.created_at }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <Link :href="route('users.edit', user.id)" class="p-2 text-gray-400 hover:text-brand hover:bg-brand-50 rounded-lg transition-colors">
                                        <Edit2 class="w-4 h-4" />
                                    </Link>
                                    <button @click="confirmDelete(user)" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="users.data.length === 0">
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                No users found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <p class="text-sm text-gray-500">Showing {{ users.data.length }} of {{ users.total }} users</p>
                <Pagination :links="users.links" />
            </div>
        </div>

        <!-- Delete Modal -->
        <Modal :show="isDeleteModalOpen" @close="isDeleteModalOpen = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Delete User?</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Are you sure you want to delete <span class="font-bold">{{ userToDelete?.name }}</span>? This action cannot be undone.
                </p>
                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="isDeleteModalOpen = false"> Cancel </SecondaryButton>
                    <DangerButton class="ms-3" @click="deleteUser"> Delete User </DangerButton>
                </div>
            </div>
        </Modal>
    </AdminLayout>
</template>
