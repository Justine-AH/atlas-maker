<script setup lang="ts">
    defineProps<{ 
        show: boolean
    }>();

    const emit = defineEmits(['close']);
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center"
    >
        <div class="absolute inset-0 bg-black/40" @click="emit('close')"></div>

        <div class="relative max-w-5xl rounded-xl bg-white p-6 shadow-xl">
            <slot />
        </div>
    </div>
</template>
