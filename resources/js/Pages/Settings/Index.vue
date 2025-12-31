<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { 
    User, Lock, Shield, ChevronRight, Save, Key 
} from 'lucide-vue-next';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';

const page = usePage();

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Settings" />

    <AdminLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Settings</h2>
                    <p class="text-gray-500 text-sm">Manage your profile, security, and preferences.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Navigation (Optional Side Menu for Settings) -->
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-4">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 px-2">Account</h3>
                        <nav class="space-y-1">
                            <a href="#profile" class="flex items-center justify-between px-3 py-2 bg-brand-50 text-brand rounded-lg font-medium text-sm">
                                <div class="flex items-center gap-3">
                                    <User class="w-4 h-4" />
                                    Profile Information
                                </div>
                                <ChevronRight class="w-4 h-4" />
                            </a>
                            <a href="#password" class="flex items-center justify-between px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg font-medium text-sm transition-colors">
                                <div class="flex items-center gap-3">
                                    <Lock class="w-4 h-4" />
                                    Security (Password)
                                </div>
                            </a>
                        </nav>
                        
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-4 px-2">System</h3>
                        <nav class="space-y-1">
                             <a href="#" class="flex items-center justify-between px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg font-medium text-sm transition-colors">
                                <div class="flex items-center gap-3">
                                    <Shield class="w-4 h-4" />
                                    Roles & Permissions
                                </div>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Profile Information -->
                    <div id="profile" class="bg-white p-8 rounded-2xl border border-gray-100 shadow-card scroll-mt-24">
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                            class="max-w-xl"
                        />
                    </div>

                    <!-- Update Password -->
                    <div id="password" class="bg-white p-8 rounded-2xl border border-gray-100 shadow-card scroll-mt-24">
                        <UpdatePasswordForm class="max-w-xl" />
                    </div>

                    <!-- Delete Account -->
                    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-card">
                        <DeleteUserForm class="max-w-xl" />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
