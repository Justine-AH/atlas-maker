<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <aside class="w-64 bg-white border-r flex flex-col">

        <div class="h-16 flex items-center px-6 border-b">
            <h2 class="text-xl font-bold tracking-tight">Atlas</h2>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1">
            <Link
                href="/"
                class="block px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
            >
                Dashboard
            </Link>

            <Link
                href="/timeline"
                class="block px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
            >
                Timeline
            </Link>

            <Link
                href="/maps"
                class="block px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
            >
                Maps
            </Link>

            <Link
                href="/entities"
                class="block px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
            >
                Entities
            </Link>
        </nav>

    </aside>
</template>