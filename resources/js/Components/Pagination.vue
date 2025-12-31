<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

defineProps({
    links: Array,
});
</script>

<template>
    <nav v-if="links.length > 3" class="flex items-center gap-1">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                class="px-3 py-2 text-sm font-bold rounded-lg transition-colors"
                :class="link.active 
                    ? 'bg-brand text-white shadow-glow' 
                    : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                v-html="link.label"
            />
            <span
                v-else
                class="px-3 py-2 text-sm text-gray-400"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
