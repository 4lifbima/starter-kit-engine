<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { 
    Shield, FileText, Scale, ChevronRight, ArrowLeft, Github, Twitter, Linkedin 
} from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const activeSection = ref('privacy');

const sections = [
    { id: 'privacy', label: 'Privacy Policy', icon: Shield },
    { id: 'terms', label: 'Terms of Service', icon: FileText },
    { id: 'license', label: 'License', icon: Scale },
];
</script>

<template>
    <Head title="Legal - Privacy Policy, Terms & License" />

    <div class="bg-white text-gray-600 antialiased selection:bg-brand selection:text-white font-sans min-h-screen">
        
        <!-- Header -->
        <header class="bg-white/70 backdrop-blur-xl border-b border-gray-100/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <Link href="/" class="flex items-center gap-3 group">
                        <div class="relative flex items-center justify-center">
                            <img src="/larav.png" class="w-68 h-12 transition-transform duration-300 group-hover:scale-105" alt="Logo">
                        </div>
                    </Link>

                    <!-- Back Button -->
                    <Link href="/" class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand transition-colors">
                        <ArrowLeft class="w-4 h-4" />
                        Back to Home
                    </Link>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative py-16 overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0 h-full w-full bg-white bg-grid-slate-100 [mask-image:linear-gradient(to_bottom,white,transparent)]"></div>
            <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-gray-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>

            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-white border border-gray-200 shadow-sm text-gray-600 text-xs font-bold tracking-wide uppercase mb-6">
                    <Shield class="w-4 h-4 mr-2 text-brand" />
                    Legal Information
                </span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                    Legal & <span class="text-gradient">Compliance</span>
                </h1>
                <p class="text-lg text-gray-500 max-w-2xl mx-auto">
                    Everything you need to know about our privacy practices, terms of service, and licensing information.
                </p>
            </div>
        </section>

        <!-- Main Content -->
        <section class="py-12 relative">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-8">
                    
                    <!-- Sidebar Navigation -->
                    <aside class="lg:w-72 flex-shrink-0">
                        <div class="sticky top-28 bg-white rounded-2xl shadow-card border border-gray-100 p-4">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider px-4 mb-3">Sections</h3>
                            <nav class="space-y-1">
                                <button 
                                    v-for="section in sections" 
                                    :key="section.id"
                                    @click="activeSection = section.id"
                                    :class="[
                                        'w-full flex items-center gap-3 px-4 py-3 rounded-xl text-left font-medium transition-all duration-200',
                                        activeSection === section.id 
                                            ? 'bg-brand-50 text-brand border border-brand-100' 
                                            : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'
                                    ]"
                                >
                                    <component :is="section.icon" class="w-5 h-5" />
                                    {{ section.label }}
                                    <ChevronRight v-if="activeSection === section.id" class="w-4 h-4 ml-auto" />
                                </button>
                            </nav>
                            
                            <div class="mt-6 pt-6 border-t border-gray-100 px-4">
                                <p class="text-xs text-gray-400">Last updated</p>
                                <p class="text-sm font-medium text-gray-700">December 31, 2025</p>
                            </div>
                        </div>
                    </aside>

                    <!-- Content Area -->
                    <main class="flex-1 min-w-0">
                        
                        <!-- Privacy Policy -->
                        <article v-show="activeSection === 'privacy'" class="bg-white rounded-2xl shadow-card border border-gray-100 p-8 lg:p-10">
                            <div class="flex items-center gap-3 mb-8">
                                <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center text-brand">
                                    <Shield class="w-6 h-6" />
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900">Privacy Policy</h2>
                                    <p class="text-sm text-gray-500">How we handle your data</p>
                                </div>
                            </div>

                            <div class="prose prose-gray max-w-none">
                                <h3 class="text-lg font-bold text-gray-900 mb-3">1. Information We Collect</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    We collect information you provide directly to us, such as when you create an account, 
                                    make a purchase, or contact us for support. This may include your name, email address, 
                                    and any other information you choose to provide.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">2. How We Use Your Information</h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">We use the information we collect to:</p>
                                <ul class="list-disc list-inside text-gray-600 space-y-2 mb-6 ml-4">
                                    <li>Provide, maintain, and improve our services</li>
                                    <li>Process transactions and send related information</li>
                                    <li>Send you technical notices, updates, and support messages</li>
                                    <li>Respond to your comments, questions, and customer service requests</li>
                                    <li>Monitor and analyze trends, usage, and activities</li>
                                </ul>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">3. Information Sharing</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    We do not share, sell, rent, or trade your personal information with third parties 
                                    for their commercial purposes. We may share information with vendors, consultants, 
                                    and other service providers who need access to such information to carry out work on our behalf.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">4. Data Security</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    We take reasonable measures to help protect information about you from loss, theft, 
                                    misuse, unauthorized access, disclosure, alteration, and destruction. All data is 
                                    encrypted in transit using SSL/TLS protocols.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">5. Your Rights</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    You have the right to access, update, or delete your personal information at any time. 
                                    You can do this through your account settings or by contacting our support team.
                                </p>

                                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                                    <h4 class="font-bold text-gray-900 mb-2">Contact Us</h4>
                                    <p class="text-gray-600 text-sm">
                                        If you have any questions about this Privacy Policy, please contact us at 
                                        <a href="mailto:privacy@starterkit.dev" class="text-brand hover:text-brand-dark font-medium">privacy@starterkit.dev</a>
                                    </p>
                                </div>
                            </div>
                        </article>

                        <!-- Terms of Service -->
                        <article v-show="activeSection === 'terms'" class="bg-white rounded-2xl shadow-card border border-gray-100 p-8 lg:p-10">
                            <div class="flex items-center gap-3 mb-8">
                                <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center text-brand">
                                    <FileText class="w-6 h-6" />
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900">Terms of Service</h2>
                                    <p class="text-sm text-gray-500">Rules and guidelines for using our service</p>
                                </div>
                            </div>

                            <div class="prose prose-gray max-w-none">
                                <h3 class="text-lg font-bold text-gray-900 mb-3">1. Acceptance of Terms</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    By accessing and using Starter KIT, you accept and agree to be bound by the terms 
                                    and provisions of this agreement. If you do not agree to abide by these terms, 
                                    please do not use this service.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">2. Use License</h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    Permission is granted to use Starter KIT for personal and commercial projects, 
                                    subject to the following conditions:
                                </p>
                                <ul class="list-disc list-inside text-gray-600 space-y-2 mb-6 ml-4">
                                    <li>You may not redistribute the source code as a competing product</li>
                                    <li>You may not remove any copyright or proprietary notices</li>
                                    <li>You must include the original license in any copies</li>
                                    <li>Attribution is appreciated but not required</li>
                                </ul>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">3. User Responsibilities</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    You are responsible for maintaining the confidentiality of your account and password. 
                                    You agree to accept responsibility for all activities that occur under your account 
                                    or password.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">4. Intellectual Property</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    The service and its original content, features, and functionality are owned by 
                                    Starter KIT and are protected by international copyright, trademark, patent, 
                                    trade secret, and other intellectual property laws.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">5. Limitation of Liability</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    In no event shall Starter KIT be liable for any indirect, incidental, special, 
                                    consequential, or punitive damages, including without limitation, loss of profits, 
                                    data, use, goodwill, or other intangible losses.
                                </p>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">6. Changes to Terms</h3>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    We reserve the right to modify or replace these terms at any time. It is your 
                                    responsibility to check these terms periodically for changes. Your continued use 
                                    of the service following any changes constitutes acceptance of those changes.
                                </p>

                                <div class="bg-brand-50 rounded-xl p-6 border border-brand-100">
                                    <h4 class="font-bold text-gray-900 mb-2">Questions?</h4>
                                    <p class="text-gray-600 text-sm">
                                        If you have any questions about these Terms of Service, please contact us at 
                                        <a href="mailto:legal@starterkit.dev" class="text-brand hover:text-brand-dark font-medium">legal@starterkit.dev</a>
                                    </p>
                                </div>
                            </div>
                        </article>

                        <!-- License -->
                        <article v-show="activeSection === 'license'" class="bg-white rounded-2xl shadow-card border border-gray-100 p-8 lg:p-10">
                            <div class="flex items-center gap-3 mb-8">
                                <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center text-brand">
                                    <Scale class="w-6 h-6" />
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900">License</h2>
                                    <p class="text-sm text-gray-500">MIT License</p>
                                </div>
                            </div>

                            <div class="prose prose-gray max-w-none">
                                <div class="bg-gray-900 rounded-xl p-6 mb-8 overflow-x-auto">
                                    <pre class="text-gray-300 text-sm font-mono whitespace-pre-wrap leading-relaxed">MIT License

Copyright (c) 2025 Starter KIT Engine

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.</pre>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">What does this mean?</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                                    <div class="bg-green-50 rounded-xl p-5 border border-green-100">
                                        <h4 class="font-bold text-green-800 mb-3 flex items-center gap-2">
                                            <span class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-xs">✓</span>
                                            You CAN
                                        </h4>
                                        <ul class="text-sm text-green-700 space-y-2">
                                            <li>✓ Use commercially</li>
                                            <li>✓ Modify the source code</li>
                                            <li>✓ Distribute copies</li>
                                            <li>✓ Use privately</li>
                                            <li>✓ Sublicense</li>
                                        </ul>
                                    </div>
                                    <div class="bg-red-50 rounded-xl p-5 border border-red-100">
                                        <h4 class="font-bold text-red-800 mb-3 flex items-center gap-2">
                                            <span class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-white text-xs">✕</span>
                                            Limitations
                                        </h4>
                                        <ul class="text-sm text-red-700 space-y-2">
                                            <li>✕ No liability</li>
                                            <li>✕ No warranty</li>
                                            <li>✕ Must include license</li>
                                            <li>✕ Must include copyright</li>
                                        </ul>
                                    </div>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 mb-3">Third-Party Licenses</h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    Starter KIT includes several open-source packages, each with their own licenses:
                                </p>
                                
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <span class="font-medium text-gray-700">Laravel Framework</span>
                                        <span class="text-sm text-gray-500 bg-white px-3 py-1 rounded-full border">MIT</span>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <span class="font-medium text-gray-700">Vue.js</span>
                                        <span class="text-sm text-gray-500 bg-white px-3 py-1 rounded-full border">MIT</span>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <span class="font-medium text-gray-700">Inertia.js</span>
                                        <span class="text-sm text-gray-500 bg-white px-3 py-1 rounded-full border">MIT</span>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <span class="font-medium text-gray-700">Tailwind CSS</span>
                                        <span class="text-sm text-gray-500 bg-white px-3 py-1 rounded-full border">MIT</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </main>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-950 text-gray-400 py-12 border-t border-gray-800 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center gap-2 text-white font-bold text-lg mb-4 md:mb-0">
                        <div class="w-6 h-6 bg-brand rounded flex items-center justify-center text-xs shadow-glow">S</div>
                        Starter KIT
                    </div>
                    <p class="text-sm">© 2025 Starter KIT Engine. All rights reserved.</p>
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
