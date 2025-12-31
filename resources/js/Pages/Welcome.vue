<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { 
    Menu, Download, BookOpen, Zap, Layers, Lock, Server, Code, Box, Crown, Quote, Github, Twitter, Linkedin, Users 
} from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});

onMounted(() => {
    // Mobile Menu Toggle
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');

    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            // Animate fade in
            if (!menu.classList.contains('hidden')) {
                menu.classList.add('animate-fade-in-up');
            } else {
                menu.classList.remove('animate-fade-in-up');
            }
        });

        // Close menu when clicking links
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
                navbar.classList.add('shadow-sm');
                navbar.classList.add('bg-white/85');
                navbar.classList.remove('bg-white/70');
            } else {
                navbar.classList.remove('shadow-sm');
                navbar.classList.remove('bg-white/85');
                navbar.classList.add('bg-white/70');
            }
        });
    }

    // Intersection Observer for Animations
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal').forEach((el) => {
        observer.observe(el);
    });
});
</script>

<template>
    <Head title="Starter KIT Engine - Premium Laravel 12 Boilerplate" />

    <div class="bg-white text-gray-600 antialiased selection:bg-brand selection:text-white font-sans">
        
        <!-- Navbar -->
        <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-white/70 backdrop-blur-xl border-b border-gray-100/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <div class="relative flex items-center justify-center text-white font-bold">
                                <img src="/larav.png" class="w-64 h-11" alt="Logo">
                            </div>
                        </div>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#features" class="text-sm font-medium text-gray-500 hover:text-brand transition-colors">Features</a>
                        <Link href="/docs" class="text-sm font-medium text-gray-500 hover:text-brand transition-colors">Docs</Link>
                        <a href="#stack" class="text-sm font-medium text-gray-500 hover:text-brand transition-colors">Tech Stack</a>
                        <a href="#demo" class="text-sm font-medium text-gray-500 hover:text-brand transition-colors">Demo</a>
                        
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
                    <a href="#features" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-brand hover:bg-brand-50 rounded-md">Features</a>
                    <Link href="/docs" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-brand hover:bg-brand-50 rounded-md">Docs</Link> 
                    <a href="#stack" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-brand hover:bg-brand-50 rounded-md">Tech Stack</a>
                    <a href="#demo" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-brand hover:bg-brand-50 rounded-md">Demo</a>
                    
                    <div v-if="canLogin" class="mt-4 px-3 space-y-3">
                        <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="block w-full text-center px-5 py-3 rounded-lg bg-brand text-white font-bold shadow-md">Dashboard</Link>
                        <template v-else>
                            <Link :href="route('login')" class="block w-full text-center px-5 py-3 rounded-lg border border-gray-200 text-gray-700 font-medium hover:border-brand hover:text-brand">Log in</Link>
                            <Link v-if="canRegister" :href="route('register')" class="block w-full text-center px-5 py-3 rounded-lg bg-brand text-white font-bold shadow-md">Register</Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            
            <!-- Soft Modern Background Elements -->
            <div class="absolute inset-0 h-full w-full bg-white bg-grid-slate-100 [mask-image:linear-gradient(to_bottom,white,transparent)]"></div>
            
            <!-- Animated Blobs -->
            <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-gray-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-red-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-4xl mx-auto reveal active">
                    
                    <!-- Badge -->
                    <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-white border border-gray-200 shadow-sm text-gray-600 text-xs font-bold tracking-wide uppercase mb-8 hover:border-brand-200 hover:shadow-md transition-all cursor-default">
                        <span class="flex h-2 w-2 relative mr-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand"></span>
                        </span>
                        New Release: Laravel 12 Support
                    </div>

                    <!-- Headline -->
                    <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 tracking-tight leading-[1.1] mb-8">
                        Develop Faster. <br>
                        <span class="text-gradient">Build Smarter.</span>
                    </h1>
                    
                    <p class="mt-4 text-xl text-gray-500 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
                        Premium Laravel 12 package with optimal configuration, modern toolset, and structured architecture for your professional projects.
                    </p>
                    
                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="/docs#installation" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-brand text-white font-bold text-lg hover:bg-brand-dark transition-all transform hover:-translate-y-1 shadow-lg shadow-brand/30 flex items-center justify-center gap-2 ring-4 ring-transparent hover:ring-brand/10">
                            <Download class="w-5 h-5" /> Download Now
                        </a>
                        <a href="/docs" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-white text-gray-700 border border-gray-200 font-semibold text-lg hover:border-brand hover:text-brand transition-all flex items-center justify-center gap-2 group shadow-sm hover:shadow-md">
                            <BookOpen class="w-5 h-5 group-hover:text-brand text-gray-400 transition-colors" /> View Documentation
                        </a>
                    </div>
                </div>

                <!-- Abstract Dashboard Visual (Glassmorphism + Elegant Shadow) -->
                <div class="mt-20 relative reveal delay-200">
                    <div class="relative mx-auto max-w-5xl rounded-2xl shadow-2xl shadow-gray-200/50 bg-white/40 backdrop-blur-sm border border-white/50 p-3 overflow-hidden">
                        <!-- Inner Container -->
                        <div class="rounded-xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                            <!-- Browser Chrome -->
                            <div class="h-10 bg-white border-b border-gray-100 flex items-center px-4 space-x-2">
                                <div class="flex space-x-1.5">
                                    <div class="w-3 h-3 rounded-full bg-gray-200"></div>
                                    <div class="w-3 h-3 rounded-full bg-gray-200"></div>
                                    <div class="w-3 h-3 rounded-full bg-gray-200"></div>
                                </div>
                                <div class="flex-1 text-center">
                                    <div class="bg-gray-50 w-64 h-6 mx-auto rounded-md text-[10px] flex items-center justify-center text-gray-400 font-mono">localhost:8000/dashboard</div>
                                </div>
                            </div>
                            
                            <!-- Content Mockup -->
                            <div class="bg-gray-50 relative aspect-[16/9] flex">
                                <!-- Sidebar -->
                                <div class="w-64 bg-white border-r border-gray-100 hidden md:block p-6 flex-shrink-0">
                                    <div class="flex items-center gap-2 mb-8">
                                        <div class="w-6 h-6 bg-brand rounded"></div>
                                        <div class="h-4 w-24 bg-gray-200 rounded"></div>
                                    </div>
                                    <div class="space-y-4">
                                        <div class="h-8 w-full bg-brand-50 rounded-lg border border-brand-100"></div>
                                        <div class="h-8 w-full bg-white hover:bg-gray-50 rounded-lg"></div>
                                        <div class="h-8 w-full bg-white hover:bg-gray-50 rounded-lg"></div>
                                        <div class="h-8 w-full bg-white hover:bg-gray-50 rounded-lg"></div>
                                    </div>
                                </div>
                                <!-- Main Content -->
                                <div class="flex-1 p-8 overflow-hidden bg-gray-50/50">
                                    <div class="flex justify-between items-center mb-8">
                                        <div>
                                            <div class="h-6 w-32 bg-gray-200 rounded mb-2"></div>
                                            <div class="h-4 w-48 bg-gray-100 rounded"></div>
                                        </div>
                                        <div class="h-10 w-10 bg-white border border-gray-200 rounded-full shadow-sm"></div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-6 mb-8">
                                        <div class="h-32 bg-white rounded-xl shadow-card p-5 border border-gray-100/50 relative overflow-hidden">
                                            <div class="absolute top-0 right-0 p-3 opacity-10">
                                                <Users class="w-12 h-12 text-brand" />
                                            </div>
                                        </div>
                                        <div class="h-32 bg-white rounded-xl shadow-card p-5 border border-gray-100/50"></div>
                                        <div class="h-32 bg-white rounded-xl shadow-card p-5 border border-gray-100/50"></div>
                                    </div>
                                    <div class="h-full bg-white rounded-xl shadow-card border border-gray-100/50 p-6">
                                        <div class="flex items-end space-x-4 h-32 items-end pb-2">
                                            <div class="w-1/6 bg-brand/10 h-[40%] rounded-t-md"></div>
                                            <div class="w-1/6 bg-brand/20 h-[60%] rounded-t-md"></div>
                                            <div class="w-1/6 bg-brand h-[85%] rounded-t-md shadow-glow"></div>
                                            <div class="w-1/6 bg-brand/30 h-[50%] rounded-t-md"></div>
                                            <div class="w-1/6 bg-brand/10 h-[30%] rounded-t-md"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-32 bg-white relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20 reveal">
                    <span class="text-brand font-bold tracking-widest uppercase text-xs mb-4 block">Core Features</span>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">Everything You Need</h3>
                    <p class="mt-4 text-gray-500 max-w-2xl mx-auto text-lg">Complete platform without bloatware. Only essential features that have been optimized.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white p-8 rounded-2xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group reveal delay-100 hover:-translate-y-1">
                        <div class="w-12 h-12 bg-gray-50 border-2 border-slate-100 group-hover:border-red-500 rounded-xl flex items-center justify-center text-gray-700 mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <Zap class="w-6 h-6" />
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Pre-configured Laravel 12</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Optimal setup for maximum performance. Caching, queue workers, and security headers are pre-configured.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white p-8 rounded-2xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group reveal delay-200 hover:-translate-y-1">
                        <div class="w-12 h-12 bg-gray-50 border-2 border-slate-100 group-hover:border-red-500 rounded-xl flex items-center justify-center text-gray-700 mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <Layers class="w-6 h-6" />
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Modern Stack</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Inertia.js integration with Vue 3. Fast styling with Tailwind CSS v4.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white p-8 rounded-2xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group reveal delay-300 hover:-translate-y-1">
                        <div class="w-12 h-12 bg-gray-50 border-2 border-slate-100 group-hover:border-red-500 rounded-xl flex items-center justify-center text-gray-700 mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <Lock class="w-6 h-6" />
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Admin Panel Ready</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Complete dashboard with Role-Based Access Control (RBAC), User Management, and Audit Logs.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white p-8 rounded-2xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group reveal hover:-translate-y-1">
                        <div class="w-12 h-12 bg-gray-50 border-2 border-slate-100 group-hover:border-red-500 rounded-xl flex items-center justify-center text-gray-700 mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <Server class="w-6 h-6" />
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">API Support</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Integrated Laravel Sanctum for API authentication. Automatic documentation using Swagger/OpenAPI.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white p-8 rounded-2xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group reveal delay-100 hover:-translate-y-1">
                        <div class="w-12 h-12 bg-gray-50 border-2 border-slate-100 group-hover:border-red-500 rounded-xl flex items-center justify-center text-gray-700 mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <Code class="w-6 h-6" />
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Dev Tools</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Debugbar, IDE Helpers, and Factory Generators ready to use to speed up the debugging process.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white p-8 rounded-2xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group reveal delay-200 hover:-translate-y-1">
                        <div class="w-12 h-12 bg-gray-50 border-2 border-slate-100 group-hover:border-red-500 rounded-xl flex items-center justify-center text-gray-700 mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <Box class="w-6 h-6" />
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Modular Structure</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Scalable folder structure. Ready for DDD (Domain Driven Design) or Modular Monolith.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tech Stack Section -->
        <section id="stack" class="py-24 bg-gray-50/50 border-y border-gray-100 relative">
            <div class="absolute inset-0 bg-white bg-grid-slate-100 [mask-image:linear-gradient(to_bottom,transparent,white)] opacity-50"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center mb-12 reveal">
                    <h3 class="text-2xl font-bold text-gray-900">Built with the Best Technologies</h3>
                    <p class="text-gray-500 mt-2">A strong foundation for future applications.</p>
                </div>
                
                <div class="flex justify-center items-center reveal delay-100">
                    <!-- SkillIcons Container -->
                    <div class="bg-white flex p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                        <img 
                            src="https://skillicons.dev/icons?i=laravel,vue,tailwind,mysql&theme=light&perline=8" 
                            alt="Tech Stack: Laravel, Vue, React, Tailwind, MySQL"
                            class="h-12 md:h-14 w-auto object-contain hover:scale-105 transition-transform duration-300"
                        />
                        <img src="/inertia.png" alt="Inertia.js Logo" title="inertia js" class="h-12 md:h-14 w-auto object-contain rounded-xl ml-4 hover:scale-105 transition-transform duration-300" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Comparison Section -->
        <section class="py-24 bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 reveal">
                    <h3 class="text-3xl font-bold text-gray-900">Why Use Starter KIT?</h3>
                    <p class="mt-4 text-gray-600">Save hundreds of hours on initial configuration.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-card overflow-hidden border border-gray-100 reveal delay-100">
                    <div class="grid grid-cols-3 bg-gray-900 text-white p-6 font-bold text-center">
                        <div class="text-left pl-4">Comparison</div>
                        <div class="text-gray-400 font-normal">Laravel Vanilla</div>
                        <div class="text-brand font-extrabold flex items-center justify-center gap-2">
                            Starter KIT
                            <Crown class="w-5 h-5 text-gold" />
                        </div>
                    </div>

                    <!-- Row 1 -->
                    <div class="grid grid-cols-3 p-5 border-b border-gray-100 items-center hover:bg-gray-50 transition-colors">
                        <div class="font-medium text-gray-700 pl-4">Setup Time</div>
                        <div class="text-center text-gray-500">20-40 Hours</div>
                        <div class="text-center font-bold text-green-600 bg-green-50 py-1 rounded-lg">5 Minutes</div>
                    </div>
                    <!-- Row 2 -->
                    <div class="grid grid-cols-3 p-5 border-b border-gray-100 items-center hover:bg-gray-50 transition-colors">
                        <div class="font-medium text-gray-700 pl-4">Auth & Roles</div>
                        <div class="text-center text-gray-500">Manual Coding</div>
                        <div class="text-center font-bold text-brand">Pre-built (RBAC)</div>
                    </div>
                    <!-- Row 3 -->
                    <div class="grid grid-cols-3 p-5 border-b border-gray-100 items-center hover:bg-gray-50 transition-colors">
                        <div class="font-medium text-gray-700 pl-4">API Setup</div>
                        <div class="text-center text-gray-500">Basic Config</div>
                        <div class="text-center font-bold text-brand">Sanctum + Swagger</div>
                    </div>
                    <!-- Row 4 -->
                    <div class="grid grid-cols-3 p-5 items-center hover:bg-gray-50 transition-colors">
                        <div class="font-medium text-gray-700 pl-4">Frontend</div>
                        <div class="text-center text-gray-500">Blade (Basic)</div>
                        <div class="text-center font-bold text-brand">Inertia + Vue 3</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats & Testimonials -->
        <section id="demo" class="py-24 bg-gray-50/50 relative overflow-hidden">
            <div class="absolute inset-0 bg-brand opacity-[0.015]"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                    <!-- Stats -->
                    <div class="space-y-8 reveal">
                        <h3 class="text-3xl font-bold text-gray-900 leading-tight">
                            Trusted by <span class="text-brand">500+ Developers</span> to accelerate production.
                        </h3>
                        <p class="text-gray-500">
                            Focus on your unique business logic, let Starter KIT handle the base architecture, security, and frontend integration.
                        </p>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="text-4xl font-extrabold text-brand mb-2">70%</div>
                                <div class="text-sm font-medium text-gray-600">Faster Deployment</div>
                            </div>
                            <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="text-4xl font-extrabold text-brand mb-2">12+</div>
                                <div class="text-sm font-medium text-gray-600">Ready-to-Use Modules</div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Card -->
                    <div class="bg-white p-10 rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 relative reveal delay-200">
                        <Quote class="w-12 h-12 text-brand opacity-10 absolute top-8 left-8" />
                        <p class="text-lg text-gray-700 italic relative z-10 mb-8 font-light leading-relaxed">
                            "The architecture is very clean. I don't have to worry about the initial setup of Laravel, Inertia, and Tailwind. Everything works out of the box. Totally worth it!"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 border border-gray-100">AD</div>
                            <div>
                                <div class="font-bold text-gray-900">Alex Developer</div>
                                <div class="text-sm text-gray-500">Fullstack Engineer</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer / Final CTA -->
        <footer id="footer" class="bg-gray-950 text-gray-400 py-16 border-t border-gray-800 relative overflow-hidden">
            
            <!-- Glow effect in footer -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[300px] bg-brand opacity-5 blur-[120px] rounded-full pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- CTA Content -->
                <div class="text-center mb-16 border-b border-gray-800 pb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to start your dream project?</h2>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                         <a href="#" class="px-8 py-4 rounded-xl bg-brand text-white font-bold text-lg hover:bg-brand-dark transition-all shadow-glow hover:shadow-lg">
                            Download Full Source Code
                        </a>
                        <a href="#" class="px-8 py-4 rounded-xl border border-gray-700 text-white font-semibold text-lg hover:bg-gray-800 transition-all">
                            GitHub Repo
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                    <div class="col-span-1 md:col-span-1">
                        <div class="flex items-center gap-2 text-white font-bold text-xl mb-4">
                            <div class="w-6 h-6 bg-brand rounded flex items-center justify-center text-xs shadow-glow">S</div>
                            Starter KIT
                        </div>
                        <p class="text-sm text-gray-500">Building scalable Laravel applications is now easier, faster, and standardized.</p>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Product</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-brand transition-colors">Features</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Changelog</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Roadmap</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Resources</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-brand transition-colors">Documentation</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">API Reference</a></li>
                            <li><a href="#" class="hover:text-brand transition-colors">Community</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-white font-bold mb-4">Legal</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="/legal" class="hover:text-brand transition-colors">Privacy Policy</a></li>
                            <li><a href="/legal" class="hover:text-brand transition-colors">Terms of Service</a></li>
                            <li><a href="/legal" class="hover:text-brand transition-colors">License</a></li>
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
