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
});

const classes = computed(() =>
    props.active
        ? 'block w-full ps-3 pe-4 py-3 border-l-4 border-brand text-start text-base font-bold text-brand bg-brand-50 focus:outline-none focus:text-brand focus:bg-brand-100 focus:border-brand transition duration-150 ease-in-out rounded-r-xl'
        : 'block w-full ps-3 pe-4 py-3 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-brand hover:bg-brand-50 hover:border-brand/50 focus:outline-none focus:text-brand focus:bg-brand-50 focus:border-brand/50 transition duration-150 ease-in-out rounded-r-xl',
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
