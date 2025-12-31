<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { ArrowLeft } from 'lucide-vue-next';

const props = defineProps({
    user: Object,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    role: props.user.role,
    status: props.user.status,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put(route('users.update', props.user.id));
};
</script>

<template>
    <Head title="Edit User" />

    <AdminLayout>
        <div class="max-w-4xl mx-auto">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Edit User</h2>
                    <p class="text-gray-500 text-sm">Update user information.</p>
                </div>
                <Link :href="route('users.index')" class="flex items-center gap-2 text-gray-600 hover:text-brand font-medium transition-colors">
                    <ArrowLeft class="w-4 h-4" />
                    Back to Users
                </Link>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
                <form @submit.prevent="submit" class="p-8 space-y-6">
                    <!-- Basic Info -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2">Basic Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="name" value="Full Name" />
                                <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>

                            <div>
                                <InputLabel for="email" value="Email Address" />
                                <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required />
                                <InputError class="mt-2" :message="form.errors.email" />
                            </div>
                        </div>
                    </div>

                    <!-- Role & Status -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2">Role & Security</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="role" value="Role" />
                                <select 
                                    id="role" 
                                    v-model="form.role" 
                                    class="mt-1 block w-full border-gray-300 focus:border-brand focus:ring-brand rounded-xl shadow-sm h-[42px]"
                                >
                                    <option value="user">User</option>
                                    <option value="editor">Editor</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.role" />
                            </div>

                            <div>
                                <InputLabel for="status" value="Status" />
                                <select 
                                    id="status" 
                                    v-model="form.status" 
                                    class="mt-1 block w-full border-gray-300 focus:border-brand focus:ring-brand rounded-xl shadow-sm h-[42px]"
                                >
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.status" />
                            </div>
                        </div>
                    </div>

                    <!-- Password Update -->
                    <div class="space-y-4">
                         <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900">Change Password</h3>
                            <span class="text-xs text-gray-400">Leave blank to keep current password</span>
                        </div>
                         
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="password" value="New Password" />
                                <TextInput id="password" type="password" class="mt-1 block w-full" v-model="form.password" />
                                <InputError class="mt-2" :message="form.errors.password" />
                            </div>

                            <div>
                                <InputLabel for="password_confirmation" value="Confirm New Password" />
                                <TextInput id="password_confirmation" type="password" class="mt-1 block w-full" v-model="form.password_confirmation" />
                                <InputError class="mt-2" :message="form.errors.password_confirmation" />
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <Link :href="route('users.index')" class="px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition-all">Cancel</Link>
                        <PrimaryButton 
                            class="px-8 py-2.5 rounded-xl bg-brand hover:bg-brand-dark text-white shadow-glow" 
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            Save Changes
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
