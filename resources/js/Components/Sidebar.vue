<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
</script>

<template>
    <aside class="flex w-64 flex-col border-r bg-white">
        <div class="flex h-16 items-center border-b px-6">
            <h2 class="text-xl font-bold tracking-tight">Atlas</h2>
        </div>

        <nav class="flex-1 space-y-1 px-4 py-6">
            <Link
                href="/"
                class="block rounded-lg px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
            >
                Dashboard
            </Link>

            <Link
                href="/timeline"
                class="block rounded-lg px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
            >
                Timeline
            </Link>

            <Link
                href="/maps"
                class="block rounded-lg px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
            >
                Maps
            </Link>

            <Link
                href="/entities"
                class="block rounded-lg px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
            >
                Entities
            </Link>
        </nav>
    </aside>
</template>
