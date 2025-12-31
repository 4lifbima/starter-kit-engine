<script setup>
defineProps({
    modelValue: {
        type: Boolean,
    },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <input
        type="checkbox"
        :checked="modelValue"
        @change="$emit('update:modelValue', $event.target.checked)"
        class="w-5 h-5 rounded-lg border-gray-300 text-brand shadow-sm focus:ring-brand focus:ring-offset-0 transition-colors cursor-pointer"
    />
</template>
