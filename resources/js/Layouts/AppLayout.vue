<script setup lang="ts">
    import Sidebar from '@/Components/Sidebar.vue';
</script>

<template>
    <div class="flex h-screen bg-gray-50 text-gray-900">
        <Sidebar />

        <div class="flex flex-1 flex-col">
            <!-- Top Bar -->
            <header class="flex h-16 items-center border-b bg-white px-8">
                <h1 class="text-xl font-semibold tracking-tight">
                    <slot name="title" />
                </h1>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-auto bg-gray-50">
                <div class="mx-auto h-full max-w-5xl px-8 py-10">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>
