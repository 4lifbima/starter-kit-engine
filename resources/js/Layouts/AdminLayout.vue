<script setup>
import { Link, router } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { 
    LayoutDashboard, Users, ShoppingBag, PieChart, Settings, HelpCircle, LogOut, Menu, Search, Bell, Github 
} from 'lucide-vue-next';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';

const isSidebarOpen = ref(false);
const confirmingLogout = ref(false);

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

const confirmLogout = () => {
    confirmingLogout.value = true;
};

const logout = () => {
    router.post(route('logout'), {}, {
        onFinish: () => confirmingLogout.value = false,
    });
};

const closeModal = () => {
    confirmingLogout.value = false;
};
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-gray-50 text-gray-600 antialiased font-sans">
        
        <!-- Sidebar Backdrop (Mobile) -->
        <div 
            :class="[
                'fixed inset-0 bg-gray-900/50 z-20 lg:hidden transition-opacity',
                isSidebarOpen ? 'opacity-100' : 'opacity-0 hidden'
            ]" 
            @click="isSidebarOpen = false"
        ></div>

        <!-- Logout Modal -->
        <Modal :show="confirmingLogout" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Are you sure you want to log out?
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    You will need to login again to access the dashboard.
                </p>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal"> Cancel </SecondaryButton>

                    <DangerButton
                        class="ms-3"
                        @click="logout"
                    >
                        Log Out
                    </DangerButton>
                </div>
            </div>
        </Modal>

        <!-- Sidebar -->
        <aside 
            :class="[
                'fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-100 transform lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col h-full shadow-xl lg:shadow-none',
                isSidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            
            <!-- Logo -->
            <div class="h-20 flex items-center px-8 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <div class="flex items-center justify-center">
                        <img src="/larav.png" alt="Logo">
                    </div>
                </div>
            </div>

            <!-- Nav Links -->
            <div class="flex-1 overflow-y-auto no-scrollbar py-6 px-4 space-y-1">
                <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>
                
                <Link :href="route('dashboard')" :class="{'bg-brand-50 text-brand': route().current('dashboard')}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand rounded-xl font-medium transition-colors">
                    <LayoutDashboard class="w-5 h-5" />
                    Dashboard
                </Link>
                <Link :href="route('users.index')" :class="{'bg-brand-50 text-brand': route().current('users.*')}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand rounded-xl font-medium transition-colors">
                    <Users class="w-5 h-5" />
                    User Management
                </Link>
                <Link :href="route('transactions.index')" :class="{'bg-brand-50 text-brand': route().current('transactions.*')}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand rounded-xl font-medium transition-colors">
                    <ShoppingBag class="w-5 h-5" />
                    Transactions
                </Link>
                <Link :href="route('analytics.index')" :class="{'bg-brand-50 text-brand': route().current('analytics.*')}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand rounded-xl font-medium transition-colors">
                    <PieChart class="w-5 h-5" />
                    Analytics
                </Link>

                <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-8 mb-2">System</p>

                <Link :href="route('settings.index')" :class="{'bg-brand-50 text-brand': route().current('settings.*') || route().current('profile.*')}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand rounded-xl font-medium transition-colors">
                    <Settings class="w-5 h-5" />
                    Settings
                </Link>
                <Link :href="route('help.index')" :class="{'bg-brand-50 text-brand': route().current('help.*')}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand rounded-xl font-medium transition-colors">
                    <HelpCircle class="w-5 h-5" />
                    Help Center
                </Link>
            </div>

            <!-- User Profile (Bottom Sidebar) -->
            <div class="p-4 border-t border-gray-100">
                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors group">
                    <img :src="`https://ui-avatars.com/api/?name=${$page.props.auth.user.name}&background=b30202&color=fff`" alt="Admin" class="w-10 h-10 rounded-full shadow-sm">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-900 truncate">{{ $page.props.auth.user.name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $page.props.auth.user.email }}</p>
                    </div>
                    <button @click="confirmLogout" class="text-gray-400 hover:text-gray-600 cursor-pointer transition-colors">
                        <LogOut class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64 transition-all duration-300">
            
            <!-- Topbar -->
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-10 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar" class="lg:hidden p-2 text-gray-500 hover:bg-gray-100 rounded-lg">
                        <Menu class="w-6 h-6" />
                    </button>
                    <h1 class="text-xl font-bold text-gray-800 hidden sm:block">Dashboard Overview</h1>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Search (Hidden on Mobile) -->
                    <div class="hidden md:flex items-center bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 w-64 focus-within:ring-2 focus-within:ring-brand/20 focus-within:border-brand transition-all">
                        <Search class="w-4 h-4 text-gray-400 mr-2" />
                        <input type="text" placeholder="Search..." class="bg-transparent border-none outline-none text-sm w-full text-gray-700 placeholder-gray-400">
                    </div>

                    <!-- Notifications -->
                    <button class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-lg transition-colors">
                        <Bell class="w-5 h-5" />
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                    </button>

                    <!-- Divider -->
                    <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

                    <!-- Github Link -->
                    <a href="#" class="hidden sm:flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-brand transition-colors">
                        <Github class="w-5 h-5" />
                        <span>v1.0.0</span>
                    </a>
                </div>
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <slot />
                
                <div class="mt-8 text-center text-sm text-gray-400">
                    &copy; 2025 Starter KIT Engine Dashboard.
                </div>
            </main>
        </div>
    </div>
</template>
