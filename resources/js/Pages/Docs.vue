<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { 
    Menu, BookOpen, Terminal, Package, FileCode, Zap, Github, Twitter, Linkedin, Copy, Check, ChevronRight 
} from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const copied = ref(null);

const copyToClipboard = (text, id) => {
    navigator.clipboard.writeText(text);
    copied.value = id;
    setTimeout(() => copied.value = null, 2000);
};

onMounted(() => {
    // Mobile Menu Toggle
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');

    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
            });
        });
    }

    // Sticky Navbar Effect
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('shadow-sm', 'bg-white/90');
                navbar.classList.remove('bg-white/70');
            } else {
                navbar.classList.remove('shadow-sm', 'bg-white/90');
                navbar.classList.add('bg-white/70');
            }
        });
    }
});

const sections = [
    { id: 'getting-started', title: 'Getting Started' },
    { id: 'requirements', title: 'Requirements' },
    { id: 'installation', title: 'Installation' },
    { id: 'configuration', title: 'Configuration' },
    { id: 'folder-structure', title: 'Folder Structure' },
    { id: 'tech-stack', title: 'Tech Stack' },
];
</script>

<template>
    <Head title="Documentation - Starter KIT Engine" />

    <div class="bg-white text-gray-600 antialiased selection:bg-brand selection:text-white font-sans">
        
        <!-- Navbar -->
        <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-white/70 backdrop-blur-xl border-b border-gray-100/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <Link href="/" class="flex-shrink-0 flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <div class="relative flex items-center justify-center text-white font-bold">
                                <img src="/larav.png" class="w-64 h-11" alt="Logo">
                            </div>
                        </div>
                    </Link>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <Link href="/" class="text-sm font-medium text-gray-500 hover:text-brand transition-colors">Home</Link>
                        <Link href="/docs" class="text-sm font-medium text-brand border-b-2 border-brand pb-1">Docs</Link>
                        
                        <div v-if="canLogin" class="flex items-center gap-4">
                            <Link
                                v-if="$page.props.auth.user"
                                :href="route('dashboard')"
                                class="px-6 py-2.5 rounded-full bg-brand text-white text-sm font-semibold hover:bg-brand-dark transition-all shadow-glow hover:shadow-lg hover:-translate-y-0.5"
                            >
                                Dashboard
                            </Link>

                            <template v-else>
                                <Link
                                    :href="route('login')"
                                    class="text-sm font-medium text-gray-500 hover:text-brand transition-colors"
                                >
                                    Log in
                                </Link>

                                <Link
                                    v-if="canRegister"
                                    :href="route('register')"
                                    class="px-6 py-2.5 rounded-full bg-brand text-white text-sm font-semibold hover:bg-brand-dark transition-all shadow-glow hover:shadow-lg hover:-translate-y-0.5"
                                >
                                    Get Started
                                </Link>
                            </template>
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="md:hidden flex items-center">
                        <button id="mobile-menu-btn" class="text-gray-600 hover:text-brand focus:outline-none p-2">
                            <Menu class="w-6 h-6" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Panel -->
            <div id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-xl border-t border-gray-100 absolute w-full z-40">
                <div class="px-4 pt-2 pb-6 space-y-1 shadow-lg">
                    <Link href="/" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-brand hover:bg-brand-50 rounded-md">Home</Link>
                    <Link href="/docs" class="block px-3 py-3 text-base font-medium text-brand bg-brand-50 rounded-md">Docs</Link>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="pt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="flex flex-col lg:flex-row gap-12">
                    
                    <!-- Sidebar Navigation -->
                    <aside class="lg:w-64 flex-shrink-0">
                        <div class="lg:sticky lg:top-28">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">On This Page</h3>
                            <nav class="space-y-1">
                                <a 
                                    v-for="section in sections" 
                                    :key="section.id"
                                    :href="'#' + section.id"
                                    class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:text-brand hover:bg-brand-50 rounded-lg transition-colors"
                                >
                                    <ChevronRight class="w-4 h-4" />
                                    {{ section.title }}
                                </a>
                            </nav>
                        </div>
                    </aside>

                    <!-- Documentation Content -->
                    <main class="flex-1 min-w-0">
                        <!-- Header -->
                        <div class="mb-12">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-4">
                                <BookOpen class="w-4 h-4" />
                                <span>Documentation</span>
                            </div>
                            <h1 class="text-4xl font-bold text-gray-900 mb-4">Getting Started</h1>
                            <p class="text-xl text-gray-500 leading-relaxed">
                                Learn how to install and configure Starter KIT Engine for your Laravel 12 project.
                            </p>
                        </div>

                        <!-- Getting Started -->
                        <section id="getting-started" class="mb-16 scroll-mt-28">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Getting Started</h2>
                            <p class="text-gray-600 leading-relaxed mb-4">
                                Starter KIT Engine is a premium Laravel 12 boilerplate that provides a solid foundation for building modern web applications. It comes pre-configured with Vue 3, Inertia.js, and Tailwind CSS v4.
                            </p>
                            <div class="bg-brand-50 border border-brand-100 rounded-xl p-6">
                                <p class="text-brand font-medium">
                                    <Zap class="w-5 h-5 inline mr-2" />
                                    This starter kit is designed to help you build production-ready applications faster with best practices built-in.
                                </p>
                            </div>
                        </section>

                        <!-- Requirements -->
                        <section id="requirements" class="mb-16 scroll-mt-28">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Requirements</h2>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                Before you begin, make sure your development environment meets these requirements:
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                    <Package class="w-8 h-8 text-brand mb-3" />
                                    <h4 class="font-bold text-gray-900 mb-2">PHP 8.3+</h4>
                                    <p class="text-sm text-gray-500">Laravel 12 requires PHP 8.2 or higher</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                    <Terminal class="w-8 h-8 text-brand mb-3" />
                                    <h4 class="font-bold text-gray-900 mb-2">Node.js 18+</h4>
                                    <p class="text-sm text-gray-500">For Vite and frontend compilation</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                    <FileCode class="w-8 h-8 text-brand mb-3" />
                                    <h4 class="font-bold text-gray-900 mb-2">Composer 2.9.3 LTS</h4>
                                    <p class="text-sm text-gray-500">PHP dependency manager</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                    <Package class="w-8 h-8 text-brand mb-3" />
                                    <h4 class="font-bold text-gray-900 mb-2">MySQL / PostgreSQL</h4>
                                    <p class="text-sm text-gray-500">Database server</p>
                                </div>
                            </div>
                        </section>

                        <!-- Installation -->
                        <section id="installation" class="mb-16 scroll-mt-28">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Installation</h2>
                            
                            <div class="space-y-8">
                                <!-- Step 1 -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-brand text-white text-sm flex items-center justify-center">1</span>
                                        Clone the Repository
                                    </h3>
                                    <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                        <pre class="text-green-400 text-sm font-mono">git clone https://github.com/your-repo/starterkit-laravel12.git
cd starterkit-laravel12</pre>
                                        <button 
                                            @click="copyToClipboard('git clone https://github.com/your-repo/starterkit-laravel12.git\ncd starterkit-laravel12', 'clone')"
                                            class="absolute top-3 right-3 p-2 text-gray-400 hover:text-white transition-colors"
                                        >
                                            <Check v-if="copied === 'clone'" class="w-4 h-4 text-green-400" />
                                            <Copy v-else class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-brand text-white text-sm flex items-center justify-center">2</span>
                                        Install PHP Dependencies
                                    </h3>
                                    <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                        <pre class="text-green-400 text-sm font-mono">composer install</pre>
                                        <button 
                                            @click="copyToClipboard('composer install', 'composer')"
                                            class="absolute top-3 right-3 p-2 text-gray-400 hover:text-white transition-colors"
                                        >
                                            <Check v-if="copied === 'composer'" class="w-4 h-4 text-green-400" />
                                            <Copy v-else class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-brand text-white text-sm flex items-center justify-center">3</span>
                                        Install Node Dependencies
                                    </h3>
                                    <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                        <pre class="text-green-400 text-sm font-mono">npm install</pre>
                                        <button 
                                            @click="copyToClipboard('npm install', 'npm')"
                                            class="absolute top-3 right-3 p-2 text-gray-400 hover:text-white transition-colors"
                                        >
                                            <Check v-if="copied === 'npm'" class="w-4 h-4 text-green-400" />
                                            <Copy v-else class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 4 -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-brand text-white text-sm flex items-center justify-center">4</span>
                                        Environment Setup
                                    </h3>
                                    <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                        <pre class="text-green-400 text-sm font-mono">cp .env.example .env
php artisan key:generate</pre>
                                        <button 
                                            @click="copyToClipboard('cp .env.example .env\nphp artisan key:generate', 'env')"
                                            class="absolute top-3 right-3 p-2 text-gray-400 hover:text-white transition-colors"
                                        >
                                            <Check v-if="copied === 'env'" class="w-4 h-4 text-green-400" />
                                            <Copy v-else class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                 <!-- Step 5 -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-brand text-white text-sm flex items-center justify-center">5</span>
                                        Database Migration & Seeding
                                    </h3>
                                    <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                        <pre class="text-green-400 text-sm font-mono">php artisan migrate --seed
php artisan storage:link</pre>
                                        <button 
                                            @click="copyToClipboard('php artisan migrate --seed\nphp artisan storage:link', 'migrate')"
                                            class="absolute top-3 right-3 p-2 text-gray-400 hover:text-white transition-colors"
                                        >
                                            <Check v-if="copied === 'migrate'" class="w-4 h-4 text-green-400" />
                                            <Copy v-else class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 6 -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-brand text-white text-sm flex items-center justify-center">6</span>
                                        Run Development Server
                                    </h3>
                                    <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                        <pre class="text-green-400 text-sm font-mono">composer run dev</pre>
                                        <button 
                                            @click="copyToClipboard('composer run dev', 'dev')"
                                            class="absolute top-3 right-3 p-2 text-gray-400 hover:text-white transition-colors"
                                        >
                                            <Check v-if="copied === 'dev'" class="w-4 h-4 text-green-400" />
                                            <Copy v-else class="w-4 h-4" />
                                        </button>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-3">Then open <code class="bg-gray-100 px-2 py-1 rounded text-brand">http://localhost:8000</code> in your browser.</p>
                                </div>
                            </div>
                        </section>

                        <!-- Configuration -->
                        <section id="configuration" class="mb-16 scroll-mt-28">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Configuration</h2>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                Configure your <code class="bg-gray-100 px-2 py-1 rounded text-brand">.env</code> file with the following settings:
                            </p>
                            <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                <pre class="text-green-400 text-sm font-mono">APP_NAME="Starter KIT Engine"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=starterkit_laravel12
DB_USERNAME=root
DB_PASSWORD=</pre>
                            </div>
                        </section>

                        <!-- Tech Stack -->
                        <section id="tech-stack" class="mb-16 scroll-mt-28">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Tech Stack</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center hover:shadow-lg hover:border-brand/30 transition-all">
                                    <div class="text-3xl font-bold text-brand mb-2">L12</div>
                                    <div class="text-sm text-gray-600">Laravel 12</div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center hover:shadow-lg hover:border-brand/30 transition-all">
                                    <div class="text-3xl font-bold text-green-600 mb-2">Vue</div>
                                    <div class="text-sm text-gray-600">Vue 3</div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center hover:shadow-lg hover:border-brand/30 transition-all">
                                    <div class="text-3xl font-bold text-purple-600 mb-2">Inertia</div>
                                    <div class="text-sm text-gray-600">Inertia.js</div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center hover:shadow-lg hover:border-brand/30 transition-all">
                                    <div class="text-3xl font-bold text-cyan-600 mb-2">TW4</div>
                                    <div class="text-sm text-gray-600">Tailwind CSS v4</div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center hover:shadow-lg hover:border-brand/30 transition-all">
                                    <div class="text-3xl font-bold text-yellow-600 mb-2">Vite</div>
                                    <div class="text-sm text-gray-600">Vite 6</div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center hover:shadow-lg hover:border-brand/30 transition-all">
                                    <div class="text-3xl font-bold text-blue-600 mb-2">MySQL</div>
                                    <div class="text-sm text-gray-600">Database</div>
                                </div>
                            </div>
                        </section>

                        <!-- Folder Structure -->
                        <section id="folder-structure" class="mb-16 scroll-mt-28">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Folder Structure</h2>
                            <div class="relative bg-gray-900 rounded-xl p-4 overflow-x-auto">
                                <pre class="text-gray-300 text-sm font-mono">├── app/
│   ├── Http/Controllers/
│   └── Models/
├── resources/
│   ├── js/
│   │   ├── Components/
│   │   ├── Layouts/
│   │   └── Pages/
│   └── css/
│       └── app.css
├── routes/
│   └── web.php
└── database/
    ├── migrations/
    └── seeders/</pre>
                            </div>
                        </section>
                    </main>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-950 text-gray-400 py-16 border-t border-gray-800 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[300px] bg-brand opacity-5 blur-[120px] rounded-full pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                    <div class="col-span-1 md:col-span-1">
                        <div class="flex items-center gap-2 text-white font-bold text-xl mb-4">
                            <div class="w-6 h-6 bg-brand rounded flex items-center justify-center text-xs shadow-glow">S</div>
                            Starter KIT
                        </div>
                        <p class="text-sm text-gray-500">Membangun aplikasi Laravel scalable kini lebih mudah, cepat, dan terstandarisasi.</p>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Produk</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="/#features" class="hover:text-brand transition-colors">Fitur</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Changelog</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Roadmap</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Resource</h5>
                        <ul class="space-y-2 text-sm">
                            <li><Link href="/docs" class="hover:text-brand transition-colors">Dokumentasi</Link></li>
                            <li><a href="#" class="hover:text-brand transition-colors">API Reference</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Komunitas</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Legal</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-brand transition-colors">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Terms of Service</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">License</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm">&copy; 2025 Starter KIT Engine. All rights reserved.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-white transition-colors"><Github class="w-5 h-5" /></a>
                        <a href="#" class="hover:text-white transition-colors"><Twitter class="w-5 h-5" /></a>
                        <a href="#" class="hover:text-white transition-colors"><Linkedin class="w-5 h-5" /></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
