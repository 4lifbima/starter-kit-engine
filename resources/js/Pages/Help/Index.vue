<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { 
    HelpCircle, ChevronDown, ChevronUp, BookOpen, MessageCircle, ExternalLink 
} from 'lucide-vue-next';

const props = defineProps({
    faqs: Array,
});

const openIndex = ref(null);

const toggle = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};
</script>

<template>
    <Head title="Help Center" />

    <AdminLayout>
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-brand-50 text-brand rounded-2xl mb-4">
                    <HelpCircle class="w-8 h-8" />
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Help Center</h2>
                <p class="text-gray-500 mt-2">Find answers to frequently asked questions.</p>
            </div>

            <!-- FAQ Accordion -->
            <div class="space-y-4 mb-12">
                <div 
                    v-for="(faq, index) in faqs" 
                    :key="index"
                    class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden"
                >
                    <button 
                        @click="toggle(index)"
                        class="w-full px-6 py-5 flex items-center justify-between text-left hover:bg-gray-50 transition-colors"
                    >
                        <span class="font-bold text-gray-900">{{ faq.question }}</span>
                        <component :is="openIndex === index ? ChevronUp : ChevronDown" class="w-5 h-5 text-gray-400" />
                    </button>
                    <div 
                        v-show="openIndex === index"
                        class="px-6 pb-5 text-gray-600 leading-relaxed border-t border-gray-100 pt-4"
                    >
                        {{ faq.answer }}
                    </div>
                </div>
            </div>

            <!-- Additional Resources -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                            <BookOpen class="w-6 h-6" />
                        </div>
                        <h3 class="font-bold text-gray-900">Documentation</h3>
                    </div>
                    <p class="text-gray-500 text-sm mb-4">Read the full documentation to learn more about the system.</p>
                    <a href="route ('docs')" class="inline-flex items-center gap-2 text-brand font-medium hover:text-brand-dark transition-colors">
                        View Docs <ExternalLink class="w-4 h-4" />
                    </a>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-card hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                            <MessageCircle class="w-6 h-6" />
                        </div>
                        <h3 class="font-bold text-gray-900">Contact Support</h3>
                    </div>
                    <p class="text-gray-500 text-sm mb-4">Need more help? Reach out to our support team.</p>
                    <a href="mailto:support@example.com" class="inline-flex items-center gap-2 text-brand font-medium hover:text-brand-dark transition-colors">
                        Email Us <ExternalLink class="w-4 h-4" />
                    </a>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
