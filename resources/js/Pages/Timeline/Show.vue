<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    import { computed, ref, watch } from 'vue';
    import TimelineEventView from '@/Components/TimelineEventView.vue';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import type { TimelineTrack, TimelineTrackList } from '@/types/timeline';

    const props = defineProps<{
        track: TimelineTrack;
        tracklist: TimelineTrackList[];
    }>();

    const ziggyRoute = route
    const track = computed(() => props.track);
    const selectedTrackId = ref(props.track.id);

    watch(selectedTrackId, (id) => {
        const selected = props.tracklist.find((t) => t.id === id);
        if (!selected) return;
        router.visit(route('timeline.show', selected.slug));
    });

    const sortedEvents = computed(() => {
        return [...track.value.events]
            .map((event) => ({
                ...event,
                dates: [...event.dates].sort(
                    (a, b) => a.dateGroup.index - b.dateGroup.index,
                ),
            }))
            .sort((a, b) => {
                const da = a.dates[0];
                const db = b.dates[0];

                if (!da || !db) return 0;

                if (da.year !== db.year) return da.year - db.year;
                if ((da.month ?? 0) !== (db.month ?? 0))
                    return (da.month ?? 0) - (db.month ?? 0);
                if ((da.day ?? 0) !== (db.day ?? 0))
                    return (da.day ?? 0) - (db.day ?? 0);

                return 0;
            });
    });
</script>

<template>
    <AppLayout>
        <template #title>
            {{ track.name }}
        </template>

        <div>
            <div class="mb-6 flex items-center justify-between">
                <select
                    v-model="selectedTrackId"
                    class="rounded-md border bg-white px-3 py-2 text-sm"
                >
                    <option
                        v-for="track in tracklist"
                        :key="track.id"
                        :value="track.id"
                    >
                        {{ track.name }}
                    </option>
                </select>
                <button
                    @click="
                        $inertia.visit(ziggyRoute('timeline.edit', props.track.slug))
                    "
                    class="rounded-md bg-green-600 px-3 py-2 text-sm text-white transition hover:bg-green-700"
                >
                    Edit
                </button>
            </div>
            <div v-if="sortedEvents.length > 0" class="space-y-6">
                <TimelineEventView :sorted-events="sortedEvents" />
            </div>
            <div
                v-else
                class="rounded-xl border border-dashed bg-gray-50 py-16 text-center"
            >
                <p class="text-lg font-semibold text-gray-700">Empty Track</p>
                <p class="mt-2 text-sm text-gray-500">
                    Add events to start building this timeline.
                </p>
            </div>
        </div>
    </AppLayout>
</template>
