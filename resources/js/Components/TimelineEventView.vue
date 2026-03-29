<script setup lang="ts">
    import { marked } from 'marked';

    const props = defineProps<{
        sortedEvents: any;
    }>();
    
    const renderMarkdown = (text: string) => {
        return marked.parse(text);
    };
</script>

<template>
    <div
        v-for="event in props.sortedEvents"
        :key="event.id"
        class="rounded-xl border bg-white p-6 shadow-sm"
        :style="{
            backgroundColor: event.primaryTag?.color + '20',
            borderColor: event.primaryTag?.color,
        }"
    >
        <div class="mb-2 flex flex-wrap gap-2">
            <span
                v-for="date in event.dates"
                :key="date.dateGroup.index"
                class="rounded-md border px-2 py-1 text-xs font-medium"
                :style="{
                    backgroundColor: date.dateGroup?.color + '20',
                    color: date.dateGroup?.color,
                    borderColor: date.dateGroup?.color,
                }"
            >
                {{ date.month ? date.month + '-' : '' }}
                {{ date.day ? date.day + '-' : '' }}
                {{ date.year }} {{ date.dateGroup.name }}
            </span>
        </div>

        <h3 class="text-lg font-semibold">
            {{ event.title }}
        </h3>

        <div
            class="prose prose-sm mt-2 text-gray-700"
            v-html="renderMarkdown(event.body)"
        ></div>
        <div class="mt-4 flex flex-wrap gap-2">
            <span
                v-for="tag in event.tags"
                class="rounded-md border px-2 py-1 text-xs font-medium"
                :key="tag.id"
                :style="{
                    backgroundColor: tag?.color + '20',
                    color: tag?.color,
                    borderColor: tag?.color,
                }"
            >
                {{ tag?.name }}
            </span>
        </div>
    </div>
</template>