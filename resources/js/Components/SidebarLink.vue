<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
    },
    icon: {
        type: [Object, Function],
        default: null,
    },
});

const classes = computed(() =>
    props.active
        ? 'flex items-center gap-3 px-4 py-3 bg-brand-50 text-brand rounded-xl font-medium transition-colors border-l-4 border-brand'
        : 'flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors border-l-4 border-transparent'
);
</script>

<template>
    <Link :href="href" :class="classes">
        <component :is="icon" v-if="icon" class="w-5 h-5" />
        <slot />
    </Link>
</template>
