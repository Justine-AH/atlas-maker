<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    import { marked } from 'marked'
    import { computed, ref, watch } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import type { TimelineTrack, TimelineTrackList } from '@/types/timeline'

    const props = defineProps<{
        track: TimelineTrack
        tracklist: TimelineTrackList[]
    }>()

    const track = computed(() => props.track)
    const selectedTrackId = ref(props.track.id)

    watch(selectedTrackId, (id) => {
        const selected = props.tracklist.find(t => t.id === id)
        if (!selected) return
        router.visit(route('timeline.show', selected.slug))
    })

    const renderMarkdown = (text: string) => {
        return marked.parse(text)
    }

    const sortedEvents = computed(() => {
        return [...track.value.events]
            .map(event => ({
                ...event,
                dates: [...event.dates].sort(
                    (a, b) => a.dateGroup.index - b.dateGroup.index
                ),
            }))
            .sort((a, b) => {
                const da = a.dates[0]
                const db = b.dates[0]

                if (!da || !db) return 0

                if (da.year !== db.year) return da.year - db.year
                if ((da.month ?? 0) !== (db.month ?? 0))
                    return (da.month ?? 0) - (db.month ?? 0)
                if ((da.day ?? 0) !== (db.day ?? 0))
                    return (da.day ?? 0) - (db.day ?? 0)

                return 0
            })
    })
</script>

<template>
    <AppLayout>
        <template #title>
            {{ track.name }}
        </template>

        <div>
            <div class="flex items-center justify-between mb-6">
                <select
                    v-model="selectedTrackId"
                    class="border rounded-md px-3 py-2 text-sm bg-white"
                >
                    <option
                    v-for="track in tracklist"
                    :key="track.id"
                    :value="track.id"
                    >
                    {{ track.name }}
                    </option>
                </select>
            </div>
            <div 
                v-if="sortedEvents.length > 0"
                class="space-y-6"
            >
                <div 
                    v-for="event in sortedEvents"
                    :key="event.id"
                    class="bg-white border rounded-xl p-6 shadow-sm"
                    :style="{ 
                        backgroundColor: event.primaryTag?.color + '20',
                        borderColor: event.primaryTag?.color 
                    }"
                >
                    <div class="flex flex-wrap gap-2 mb-2">
                        <span
                            v-for="date in event.dates"
                            :key="date.dateGroup.index"
                            class="text-xs font-medium px-2 py-1 rounded-md border"
                            :style="{ 
                                backgroundColor: date.dateGroup?.color + '20',
                                color: date.dateGroup?.color,
                                borderColor: date.dateGroup?.color
                            }"
                        >
                            {{ date.month ? date.month + '-' : "" }}{{ date.day ? date.day + '-' : "" }}{{ date.year }} {{ date.dateGroup.name }}
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold">
                        {{ event.title }}
                    </h3>

                    <div
                        class="prose prose-sm mt-2 text-gray-700"
                        v-html="renderMarkdown(event.body)"
                    ></div>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span
                            v-for="tag in event.tags"
                            class="text-xs font-medium px-2 py-1 rounded-md border"
                            :key="tag.id"
                            :style="{ 
                                backgroundColor: tag?.color + '20',
                                color: tag?.color,
                                borderColor: tag?.color 
                            }"
                        >
                            {{ tag?.name }}
                        </span>
                    </div>
                </div>
            </div>
            <div
                v-else
                class="border border-dashed rounded-xl py-16 text-center bg-gray-50"
            >
                <p class="text-lg font-semibold text-gray-700">
                    Empty Track
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Add events to start building this timeline.
                </p>
            </div>
        </div>
    </AppLayout>
</template>