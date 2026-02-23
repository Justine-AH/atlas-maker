<script setup lang="ts">
    import { marked } from 'marked'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import { mockTimeline } from '@/mock/timeline'
    import type { EventDate } from '@/types/timeline'

    const renderMarkdown = (text: string) => {
        return marked.parse(text)
    }
    const track = mockTimeline[0]

    const normalizedEvents = track.events.map(event => ({
        ...event,
        dates: [...event.dates].sort((a, b) => a.index - b.index)
    }))

    const sortedEvents = normalizedEvents.sort((a, b) => {
        const da = a.dates[0]
        const db = b.dates[0]

        const normalizeYear = (d: EventDate) =>
            d.reverseYear ? -d.year : d.year

        const ya = normalizeYear(da)
        const yb = normalizeYear(db)

        if (ya !== yb) return ya - yb
        if ((da.month ?? 0) !== (db.month ?? 0))
            return (da.month ?? 0) - (db.month ?? 0)
        if ((da.day ?? 0) !== (db.day ?? 0))
            return (da.day ?? 0) - (db.day ?? 0)

        return 0
    })
</script>

<template>
    <AppLayout>
        <template #title>Timeline</template>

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
    </AppLayout>
</template>