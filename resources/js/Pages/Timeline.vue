<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3'
    import { marked } from 'marked'
    import { ref, computed } from 'vue'
    import Modal from '@/Components/Modal.vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import type { TimelineTrack } from '@/types/timeline'

    const props = defineProps<{
        tracks: TimelineTrack[]
    }>()

    const renderMarkdown = (text: string) => {
        return marked.parse(text)
    }

    const activeTrackId = ref(props.tracks[0]?.id)

    const activeTrack = computed(() =>
        props.tracks.find(t => t.id === activeTrackId.value) ?? null
    )

    const sortedEvents = computed(() => {
        if (!activeTrack.value) return []

        return activeTrack.value.events.map(event => ({
            ...event,
            dates: [...event.dates].sort((a, b) => a.dateGroup.index - b.dateGroup.index),
        })).sort((a, b) => {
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

    const showCreateModal = ref(false)

    const form = useForm({
        name: ''
    })

    const submitTrack = () => {
        console.log(form.data)
        form.post(route('timeline.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showCreateModal.value = false
                form.reset()
            }
        })
    }
</script>

<template>
    <AppLayout>
        <template #title>Timeline</template>

        <div>
            <div class="flex items-center justify-between mb-6">
                <select
                    v-model="activeTrackId"
                    class="border rounded-md px-3 py-2 text-sm bg-white"
                >
                    <option
                    v-for="track in tracks"
                    :key="track.id"
                    :value="track.id"
                    >
                    {{ track.name }}
                    </option>
                </select>
                <button
                    @click="showCreateModal = true"
                    class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 transition"
                >
                    New Track
                </button>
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

        <Modal :show="showCreateModal" @close="showCreateModal = false">
            <h2 class="text-lg font-semibold mb-4">Create Track</h2>

            <input
                v-model="form.name"
                class="border rounded-md w-full px-3 py-2 mb-4"
                placeholder="Track name"
            />

            <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                {{ form.errors.name }}
            </div>

            <div class="flex justify-end gap-2">
                <button 
                    class="border px-4 py-2 rounded-md cursor-pointer hover:bg-gray-50"
                    @click="showCreateModal = false"
                >
                    Cancel
                </button>
                <button
                    class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-500"
                    @click="submitTrack"
                >
                    Create
                </button>
            </div>
        </Modal>
    </AppLayout>
</template>