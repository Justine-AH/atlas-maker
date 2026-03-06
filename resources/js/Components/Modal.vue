<script setup lang="ts">
    defineProps<{ show: boolean }>()

    const emit = defineEmits(['close'])
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center">
        <div
            class="absolute inset-0 bg-black/40"
            @click="emit('close')"
        ></div>

        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md p-6">
            <slot />
        </div>
    </div>
</template>