<script setup lang="ts">
import Sidebar from '@/Components/Sidebar.vue'
</script>

<template>
    <div class="flex h-screen bg-gray-50 text-gray-900">

        <Sidebar />

        <div class="flex flex-col flex-1">

        <!-- Top Bar -->
        <header class="h-16 bg-white border-b flex items-center px-8">
            <h1 class="text-xl font-semibold tracking-tight">
            <slot name="title" />
            </h1>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-auto bg-gray-50">
            <div class="max-w-5xl mx-auto px-8 py-10 h-full">
            <slot />
            </div>
        </main>

        </div>
    </div>
</template>