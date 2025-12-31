<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-white relative overflow-hidden font-sans text-gray-900 antialiased">
        
        <!-- Background Elements -->
        <div class="absolute inset-0 h-full w-full bg-white bg-grid-slate-100 [mask-image:linear-gradient(to_bottom,white,transparent)] -z-20"></div>
        <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob -z-10"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-gray-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000 -z-10"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-red-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000 -z-10"></div>

        <!-- Logo -->
        <div class="mb-2 z-10">
            <Link href="/" class="flex flex-col items-center gap-2 group">
                <div class="relative flex items-center justify-center">
                    <img src="/larav.png" class="w-72 h-12 transition-transform duration-300 group-hover:scale-105" alt="Logo">
                </div>
            </Link>
        </div>

        <!-- Card -->
        <div
            class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white/80 backdrop-blur-xl border border-white/50 shadow-2xl shadow-gray-200/50 rounded-2xl z-10 relative overflow-hidden"
        >
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-light via-brand to-brand-dark"></div>
            <slot />
        </div>

        <div class="mt-8 text-center text-sm text-gray-400 z-10">
            &copy; 2025 Starter KIT Engine.
        </div>
    </div>
</template>
