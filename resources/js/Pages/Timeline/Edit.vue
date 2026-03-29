<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import { marked } from 'marked';
    import { computed, ref, watch } from 'vue';
    import Modal from '@/Components/Modal.vue';
    import TagTreeItem from '@/Components/TagTreeItem.vue';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import type { TimelineTrack, TimelineTrackList } from '@/types/timeline';

    const props = defineProps<{
        track: TimelineTrack;
        tracklist: TimelineTrackList[];
    }>();

    const track = computed(() => props.track);
    const selectedTrackId = ref(props.track.id);

    watch(selectedTrackId, (id) => {
        const selected = props.tracklist.find((t) => t.id === id);
        if (!selected) return;
        router.visit(route('timeline.edit', selected.slug));
    });

    const renderMarkdown = (text: string) => {
        return marked.parse(text);
    };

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
    
    const showCreateModal = ref(false);
    const showEditModal = ref(false);

    const form = useForm({
        title: '',
        body: '',
        primary_tag: '',
        tags: [] as string[],
        dates: [
            {
                date_group: '',
                year: null,
                month: null,
                day: null,
            }
        ]
    })

    const addDate = () => {
        form.dates.push({
            date_group: '',
            year: null,
            month: null,
            day: null,
        })
    }

    const submitEvent = () => {
        form.post(route('timeline.events.store', props.track.slug), {
            preserveScroll: true,
            onSuccess: () => {
                showCreateModal.value = false;
                form.reset();
            },
        });
    };
</script>

<template>
    <AppLayout>
        <template #title>
            Editing [{{ track.name }}]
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
                    @click="showEditModal = true"
                    class="rounded-md bg-green-600 px-3 py-2 text-sm text-white transition hover:bg-green-700"
                >
                    Edit Track
                </button>
            </div>
            <div class="space-y-6">
                
                <div 
                    class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 py-16 text-center cursor-pointer transition hover:border-blue-400 hover:bg-blue-50 group" 
                    @click="showCreateModal = true"
                >
                    <div class="w-12 h-12 flex items-center justify-center rounded-full border border-gray-300 bg-white transition group-hover:border-blue-400 group-hover:bg-blue-100 m-auto">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 text-gray-500 group-hover:text-blue-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-gray-700 group-hover:text-blue-700">
                        Add Event
                    </p>
                </div>
                <div
                    v-for="event in sortedEvents"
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
            </div>
        </div>

        <Modal :show="showCreateModal" @close="showCreateModal = false">
            <div class="space-y-6">

                <h2 class="text-lg font-semibold">Add Event</h2>

                <div class="flex max-h-[80vh] overflow-y-scroll">
                    <div class="w-1/2 m-2">
                        <div class="space-y-4">
                            <!-- TITLE -->
                            <div>
                                <label class="block text-sm font-medium mb-1">Title</label>
                                <input
                                    v-model="form.title"
                                    class="w-full rounded-md border px-3 py-2"
                                    placeholder="Event Title"
                                />
                            </div>
            
                            <!-- BODY -->
                            <div>
                                <label class="block text-sm font-medium mb-1">Body</label>
                                <textarea
                                    v-model="form.body"
                                    rows="4"
                                    class="w-full rounded-md border px-3 py-2"
                                    placeholder="Event description (Markdown supported)"
                                />
                            </div>
                            
                            <!-- PRIMARY TAG -->
                            <div>
                                <label class="block text-sm font-medium mb-1">Primary Tag</label>
                                <select
                                    v-model="form.primary_tag"
                                    class="w-full rounded-md border px-3 py-2"
                                >
                                    <option disabled value="">Select primary tag</option>
                                    <option
                                        v-for="tag in track.tags"
                                        :key="tag.id"
                                        :value="tag.id"
                                    >
                                        {{ tag.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- SECONDARY TAGS -->
                            <div>
                                <label class="block text-sm font-medium mb-1">Tags</label>
                                <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto border rounded-md p-2">
                                    <label
                                        v-for="tag in track.tags"
                                        :key="tag.id"
                                        class="flex items-center gap-2 text-sm rounded-md border pl-2"
                                        :style="{
                                            backgroundColor: tag?.color + '20',
                                            color: tag?.color,
                                            borderColor: tag?.color,
                                        }"
                                    >
                                        <input
                                            type="checkbox"
                                            :value="tag.id"
                                            v-model="form.tags"
                                        />
                                        {{ tag.name }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-1/2 m-2">
                        <!-- DATES -->
                        <div>
                            <label class="block text-sm font-medium mb-2">Dates</label>

                            <div
                                v-for="(date, index) in form.dates"
                                :key="index"
                                class="border rounded-md p-3 mb-3 space-y-2"
                            >
                                <div class="grid grid-cols-4 gap-2">

                                    <!-- Date Group -->
                                    <select
                                        v-model="date.date_group"
                                        class="col-span-4 rounded-md border px-2 py-1"
                                    >
                                        <option disabled value="">Calendar</option>
                                        <option
                                            v-for="group in track.dateGroups"
                                            :key="group.id"
                                            :value="group.id"
                                        >
                                            {{ group.name }}
                                        </option>
                                    </select>

                                    <input
                                        v-model.number="date.year"
                                        type="number"
                                        placeholder="Year"
                                        class="rounded-md border px-2 py-1"
                                    />

                                    <input
                                        v-model.number="date.month"
                                        type="number"
                                        placeholder="Month"
                                        class="rounded-md border px-2 py-1"
                                    />

                                    <input
                                        v-model.number="date.day"
                                        type="number"
                                        placeholder="Day"
                                        class="rounded-md border px-2 py-1"
                                    />

                                    <button
                                        type="button"
                                        class="text-xs text-red-600 hover:underline col-span-4 text-right"
                                        @click="form.dates.splice(index, 1)"
                                    >
                                        Remove Date
                                    </button>
                                </div>
                            </div>

                            <button
                                type="button"
                                class="text-sm text-blue-600 hover:underline"
                                @click="addDate"
                            >
                                + Add Date
                            </button>
                        </div>
                        
                        <div
                            v-if="Object.keys(form.errors).length"
                            class="mb-4 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700"
                        >
                            <ul class="list-disc pl-5 space-y-1">
                                <li
                                    v-for="(message, key) in form.errors"
                                    :key="key"
                                >
                                    {{ message }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="flex justify-end gap-2">
                    <button
                        class="cursor-pointer rounded-md border px-4 py-2 hover:bg-gray-50"
                        @click="showCreateModal = false"
                    >
                        Cancel
                    </button>

                    <button
                        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500"
                        @click="submitEvent"
                    >
                        Create
                    </button>
                </div>
            </div>
        </Modal>

        <Modal :show="showEditModal" @close="showEditModal = false">
            <div class="space-y-6">

                <h2 class="text-lg font-semibold">Edit Track</h2>

                <div class="flex max-h-[80vh] min-h-[50vh] overflow-y-scroll">
                    <div class="w-1/2 space-y-3 m-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-700">
                                Tags
                            </h3>

                            <button
                                class="text-sm text-blue-600 hover:underline"
                            >
                                + Add Tag
                            </button>
                        </div>
                        
                        <TagTreeItem v-for="child in track.tags" :tag="child" :level="1" :key="child.id"/>

                    </div>

                    <div class="w-1/2 space-y-3 m-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-700">
                                Date Groups
                            </h3>

                            <button
                                class="text-sm text-blue-600 hover:underline"
                            >
                                + Add Date Group
                            </button>
                        </div>

                        <div class="space-y-2">
                            <div
                                v-for="group in track.dateGroups"
                                :key="group.id"
                                class="flex items-center justify-between rounded-md border px-3 py-2"
                                :style="{
                                    backgroundColor: group.color + '20',
                                    color: group.color,
                                    borderColor: group.color,
                                }"
                            >
                                <span class="text-sm">
                                    {{ group.name }}
                                </span>

                                <button
                                    class="text-xs text-red-500 hover:underline"
                                >
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="flex justify-end gap-2">
                    <button
                        class="cursor-pointer rounded-md border px-4 py-2 hover:bg-gray-50"
                        @click="showEditModal = false"
                    >
                        Cancel
                    </button>

                    <button
                        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500"
                        @click="submitEvent"
                    >
                        Create
                    </button>
                </div>
            </div>
        </Modal>
    </AppLayout>
</template>
