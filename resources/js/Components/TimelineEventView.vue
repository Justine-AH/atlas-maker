<script setup lang="ts">
    import { marked } from 'marked';
    import { ref } from 'vue';
    import type { TimelineEvent } from '@/types/timeline';

    const props = defineProps<{
        sortedEvents: any;
    }>();
    
    const renderMarkdown = (text: string) => {
        return marked.parse(text);
    };

    const openDropdown = ref<string | null>(null)

    const toggleDropdown = (id: string) => {
        openDropdown.value = openDropdown.value === id ? null : id
    }

    const goToEdit = (event: TimelineEvent) => {
        openDropdown.value = null
        console.log(event)
    }

    const deleteTrack = (event: TimelineEvent) => {
        openDropdown.value = null

        emit('delete', event)
    }

    const restoreTrack = (event: TimelineEvent) => {
        openDropdown.value = null

        emit('restore', event)
    }

    const emit = defineEmits<{
        (e: 'delete', event: TimelineEvent): void,
        (e: 'restore', event: TimelineEvent): void
    }>()
</script>

<template>
    <div
        v-for="event in props.sortedEvents"
        :key="event.id"
        class="relative rounded-xl border bg-white p-6 shadow-sm overflow-hidden"
        :class="{
            'border-dashed border-3': event.temp,
            'deleted-bg': event._deleted
        }"
        :style="{
            backgroundColor: event.primaryTag?.color + '20',
            borderColor: event.primaryTag?.color,
        }"
    >
        <div 
            class="absolute top-4 right-4"
        >
            <button
                @click="toggleDropdown(event.id)"
                class="rounded-md p-1 text-gray-500 hover:bg-gray-200 border"
            >
                <!-- 3 dots icon -->
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </button>

            <div
                v-if="openDropdown === event.id"
                class="absolute right-0 mt-2 w-40 rounded-md border bg-white shadow-lg overflow-hidden"
            >
                <button
                    class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100"
                    @click="goToEdit(event)"
                >
                    Edit
                </button>

                <button
                    class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50"
                    @click="deleteTrack(event)"
                    v-show="!event._deleted"
                >
                    Mark for Delete
                </button>

                <button
                    class="block w-full px-4 py-2 text-left text-sm text-green-600 hover:bg-green-50"
                    @click="restoreTrack(event)"
                    v-show="event._deleted"
                >
                    Restore Event
                </button>
            </div>
        </div>

        <!-- <div class="mb-2" >
            <span
                v-if="event.temp"
                class="text-[10px] px-2 py-0.5 rounded bg-yellow-100 text-yellow-700 border border-yellow-300"
            >
                Unsaved
            </span>
        </div> -->

        <!-- <div
            v-if="event.temp"
            class="absolute left-0 top-0 h-full w-3 bg-yellow-300 "
        ></div> -->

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

<style>
    .deleted-bg {
        background-image: repeating-linear-gradient(
            45deg,
            rgba(255, 0, 0, 0.15) 0px,
            rgba(255, 0, 0, 0.15) 10px,
            transparent 10px,
            transparent 20px
        );
    }
</style>