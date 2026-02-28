<script setup lang="ts">
    import axios from 'axios'
    import { marked } from 'marked'
    import { onMounted, ref, computed } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import type { TimelineTrack } from '@/types/timeline'

    const renderMarkdown = (text: string) => {
        return marked.parse(text)
    }
    const tracks = ref<TimelineTrack[]>([])
    const activeTrackId = ref(tracks.value[0]?.id)
    const loading = ref(true)

    onMounted(async () => {
        const res = await axios.get('/api/tracks')
        tracks.value = res.data
        activeTrackId.value = tracks.value[0]?.id ?? null
        loading.value = false
    })

    const activeTrack = computed(() =>
        tracks.value.find(t => t.id === activeTrackId.value)
    )

    const sortedEvents = computed(() => {
        if (!activeTrack.value) return []

        return activeTrack.value.events.map(event => ({
            ...event,
            dates: [...event.dates].sort((a, b) => a.index - b.index),
        })).sort((a, b) => {
            const da = a.dates[0]
            const db = b.dates[0]
            if (!da || !db) return 0

            const ya = da.reverseYear ? -da.year : da.year
            const yb = db.reverseYear ? -db.year : db.year

            if (ya !== yb) return ya - yb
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
        <template #title>Timeline</template>

        <div v-if="loading" class="flex justify-center h-full">
            <div
                class="w-12 h-12 self-center border-4 border-gray-200 border-t-blue-500 rounded-full animate-spin"
            ></div>
        </div>
        <div v-else>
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
            </div>
            <div class="space-y-6">
                    <div
                        v-for="event in sortedEvents"
                        :key="event.id"
                        class="bg-white border rounded-xl p-6 shadow-sm"
                    >
                        <div class="flex flex-wrap gap-2 mb-2">
                            <span
                                v-for="date in event.dates"
                                :key="date.index"
                                class="text-xs font-medium px-2 py-1 rounded-md"
                                :style="{ 
                                    backgroundColor: date.color + '20',
                                    color: date.color 
                                }"
                            >
                                {{ date.month ? date.month + '-' : "" }}{{ date.day ? date.day + '-' : "" }}{{ date.year }} {{ date.setting }}
                            </span>
                        </div>
    
                        <h3 class="text-lg font-semibold">
                            {{ event.title }}
                        </h3>
    
                        <div
                            class="prose prose-sm mt-2 text-gray-700"
                            v-html="renderMarkdown(event.body)"
                        ></div>
                    </div>
            </div>
        </div>
    </AppLayout>
</template>