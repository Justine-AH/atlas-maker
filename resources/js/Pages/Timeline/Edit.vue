<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import axios from 'axios'
    import { computed, ref, toRaw, watch } from 'vue';
    import DateGroupsList from '@/Components/DateGroupsList.vue';
    import Modal from '@/Components/Modal.vue';
    import TagTreeList from '@/Components/TagTreeList.vue';
    import TimelineEventView from '@/Components/TimelineEventView.vue';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import type { TimelineEvent, TimelineEventDateGroup, TimelineEventTags, TimelineTrack, TimelineTrackList } from '@/types/timeline';

    const props = defineProps<{
        track: TimelineTrack;
        tracklist: TimelineTrackList[];
    }>();

    const selectedTrackId = ref(props.track.id);

    const ziggyRoute = route;

    watch(selectedTrackId, (id) => {
        const selected = props.tracklist.find((t) => t.id === id);
        if (!selected) return;
        router.visit(ziggyRoute('timeline.edit', selected.slug));
    });

    const sortedEvents = computed(() => {
        return [...events.value]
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
    
    const cloneArray = (arr: any) =>
        structuredClone(toRaw(arr))

    const showCreateTagModal = ref(false);
    const showCreateModal = ref(false);
    const showCreateDateGroupModal = ref(false);
    const showEditModal = ref(false);

    const originalTagTree = ref<TimelineEventTags[]>([])
    const tagTree = ref<TimelineEventTags[]>([])

    const originalDateGroups = ref<TimelineEventDateGroup[]>([])
    const dateGroups = ref<TimelineEventDateGroup[]>([])

    const normalizeEvents = (events: TimelineEvent[]) => {
        return events.map(event => ({
            ...event,
            temp: event.temp ?? false,
            _deleted: event._deleted ?? false,
        }))
    }

    const originalEvents = ref(
        normalizeEvents(cloneArray(props.track.events))
    )

    const events = ref(
        normalizeEvents(cloneArray(props.track.events))
    )

    const form = useForm({
        title: '',
        body: '',
        primaryTag: '',
        tags: [] as string[],
        dates: [
            {
                dateGroup: '',
                year: undefined,
                month: undefined,
                day: undefined,
            }
        ]
    })

    const tagForm = useForm({
        name: '',
        body: '',
        color: '#ff0000',
    })

    const dateGroupForm = useForm({
        name: '',
        body: '',
        color: '#ff0000',
    })

    const cancelEdit = (slug: string) => {
        if (!confirm('Cancel Edit?') && isEventsDirty.value) return
        router.visit(ziggyRoute('timeline.show', slug));
    }

    const addDate = () => {
        form.dates.push({
            dateGroup: '',
            year: undefined,
            month: undefined,
            day: undefined,
        })
    }

    const addEvent = async () => {
        try {
            await axios.post(
                route('timeline.events.validate', props.track.slug),
                form.data()
            )

            addEventLocally()

            showCreateModal.value = false
            form.reset()

        } catch (error: any) {
            if (error.response?.status === 422) {
                form.setError(error.response.data.errors)
            }
        }
    }

    const addEventLocally = () => {
        const formPrimaryTag: TimelineEventTags = flatTags.value.find((t) => t.id === form.primaryTag)!
        const formTags = form.tags.map(element => flatTags.value.find((t) => t.id === element)!)
        const formDates = form.dates.map(element => {
            return {
                ...element,
                year: element.year ?? 0,
                dateGroup: props.track.dateGroups.find(g => g.id === element.dateGroup)!
            }
        })
        events.value.push({
            id: `temp-${Date.now()}`,
            title: form.title,
            body: form.body,
            primaryTag: formPrimaryTag,
            tags: [...new Set([...formTags, formPrimaryTag])],
            dates: formDates,
            temp: true,
            _deleted: false
        })
    }

    // const submitEvents = () => {
    //     form.post(route('timeline.events.store', props.track.slug), {
    //         preserveScroll: true,
    //         onSuccess: () => {
    //             showCreateModal.value = false;
    //             form.reset();
    //         },
    //     });
    // };

    const tagSyncForm = useForm({
        tags: [] as TimelineEventTags[]
    })

    const DateGroupSyncForm = useForm({
        dateGroups: [] as TimelineEventDateGroup[]
    })

    const submitSettings = async () => {
        try {
            if (isTagDirty.value) {
                tagSyncForm.tags = tagTree.value
                await tagSyncForm.post(route('timeline.tags.sync', props.track.slug))
            }

            if (isDateGroupDirty.value) {
                DateGroupSyncForm.dateGroups = dateGroups.value
                await DateGroupSyncForm.post(route('timeline.date.sync', props.track.slug))
            }

            showEditModal.value = false
        } catch (e) {
            console.error(e)
        }
    }
    
    const openSettings = () => {
        originalTagTree.value = cloneArray(props.track.tags)
        tagTree.value = cloneArray(props.track.tags)
        originalDateGroups.value = cloneArray(props.track.dateGroups)
        dateGroups.value = cloneArray(props.track.dateGroups)
        showEditModal.value = true

        updateDateGroupIndex()
    }

    const closeSettings = () => {
        if (isDirty.value && !confirm('Discard changes?')) return
        showEditModal.value = false
    }

    const isDirty = computed(() => 
        isTagDirty.value || isDateGroupDirty.value
    )

    const isTagDirty = computed(() => 
        JSON.stringify(tagTree.value) !== JSON.stringify(originalTagTree.value)
    )

    const isDateGroupDirty = computed(() => 
        JSON.stringify(dateGroups.value) !== JSON.stringify(originalDateGroups.value)
    )

    const isEventsDirty = computed(() => 
        JSON.stringify(events.value) !== JSON.stringify(originalEvents.value)
    )

    const addTag = () => {
        tagTree.value.push({
            id: `temp-${crypto.randomUUID()}`,
            name: tagForm.name,
            color: tagForm.color,
            children: []
        })
        showCreateTagModal.value = false;
        tagForm.reset();
    };

    const addDateGroup = () => {
        dateGroups.value.push({
            id: `temp-${crypto.randomUUID()}`,
            name: dateGroupForm.name,
            color: dateGroupForm.color,
            index: -1,
        })
        showCreateDateGroupModal.value = false;
        dateGroupForm.reset();

        updateDateGroupIndex();
    };

    const updateDateGroupIndex = () => {
        dateGroups.value.forEach((element, index) => {
            element.index = index + 1
        })
    }

    const flatTags = computed(() => {
        const flatten = (nodes: TimelineEventTags[]): TimelineEventTags[] =>
            nodes.flatMap(node => [node, ...flatten(node.children ?? [])])

        return flatten(props.track.tags)
    })

    const setEventDelete = (event: TimelineEvent, setDelete: boolean = true) => {
        const index = events.value.findIndex((e: TimelineEvent) => e.id === event.id)
        if (index === -1) return

        const target = events.value[index]

        if (target.temp) {
            if (setDelete) {
                events.value.splice(index, 1)
            }
        } else {
            target._deleted = setDelete
        }
    }

    const handleDeleteEvent = (event: TimelineEvent) => setEventDelete(event, true)
    const handleRestoreEvent = (event: TimelineEvent) => setEventDelete(event, false)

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
                <div class="space-x-3">
                    <button
                        @click="openSettings"
                        class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white transition hover:bg-blue-700"
                    >
                        Track Settings
                    </button>
                    <button
                        class="rounded-md bg-red-600 px-3 py-2 text-sm text-white transition hover:bg-red-700"
                        @click="cancelEdit(track.slug)"
                    >
                        Cancel
                    </button>
                    <button
                        class="rounded-md bg-green-600 px-3 py-2 text-sm text-white transition hover:bg-green-700 disabled:bg-gray-400 disabled:text-gray-200 disabled:cursor-not-allowed disabled:hover:bg-gray-400"
                        :disabled="!isEventsDirty"
                    >
                        Save
                    </button>
                </div>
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
                <TimelineEventView 
                    :sorted-events="sortedEvents"
                    @delete="handleDeleteEvent"
                    @restore="handleRestoreEvent"
                />
            </div>
        </div>

        <Modal :show="showCreateModal" @close="showCreateModal = false">
            <div class="space-y-6 w-4xl">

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
                                    v-model="form.primaryTag"
                                    class="w-full rounded-md border px-3 py-2"
                                >
                                    <option disabled value="">Select primary tag</option>
                                    <option
                                        v-for="tag in flatTags"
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
                                        v-for="tag in flatTags"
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
                                        v-model="date.dateGroup"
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
                        @click="addEvent"
                    >
                        Create
                    </button>
                </div>
            </div>
        </Modal>

        <Modal :show="showEditModal" @close="closeSettings">
            <div class="space-y-6 w-4xl">

                <h2 class="text-lg font-semibold">Edit Track</h2>

                <div class="flex max-h-[80vh] min-h-[50vh] overflow-y-scroll">
                    <div class="w-1/2 space-y-3 m-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-700">
                                Tags
                            </h3>

                            <button
                                class="text-sm text-blue-600 hover:underline"
                                @click="showCreateTagModal = true"
                            >
                                + Add Tag
                            </button>
                        </div>
                        
                        <TagTreeList v-model:tag-tree="tagTree"/>

                    </div>

                    <div class="w-1/2 space-y-3 m-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-700">
                                Date Groups
                            </h3>

                            <button
                                class="text-sm text-blue-600 hover:underline"
                                @click="showCreateDateGroupModal = true"
                            >
                                + Add Date Group
                            </button>
                        </div>

                        <DateGroupsList v-model:date-groups="dateGroups"/>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="flex justify-end gap-2">
                    <span v-if="isDirty" class="text-xs text-yellow-600 flex items-center">
                        Unsaved Changes
                    </span>
                    <button
                        class="cursor-pointer rounded-md border px-4 py-2 hover:bg-gray-50"
                        @click="closeSettings"
                    >
                        Cancel
                    </button>

                    <button
                        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500 disabled:bg-gray-400 disabled:text-gray-200 disabled:cursor-not-allowed disabled:hover:bg-gray-400"
                        @click="submitSettings"
                        :disabled="!isDirty"
                    >
                        Save
                    </button>
                </div>
            </div>

            <Modal :show="showCreateTagModal" @close="showCreateTagModal = false">
                <div class="space-y-6 w-3xl">
    
                    <h2 class="text-lg font-semibold">Add Tag</h2>
    
                    <div class="flex max-h-[80vh]">
                        <div class="m-2 w-full">
                            <div class="space-y-4">
                                <!-- TITLE -->
                                <div>
                                    <label class="block text-sm font-medium mb-1">Title</label>
                                    <input
                                        v-model="tagForm.name"
                                        class="w-full rounded-md border px-3 py-2"
                                        placeholder="Tag Name"
                                    />
                                </div>
                
                                <!-- BODY -->
                                <!-- <div>
                                    <label class="block text-sm font-medium mb-1">Body</label>
                                    <textarea
                                        v-model="tagForm.body"
                                        rows="4"
                                        class="w-full rounded-md border px-3 py-2"
                                        placeholder="Tag Description (Markdown supported)"
                                    />
                                </div> -->
                                
                                <!-- COLOR PICKER -->
                                <div>
                                    <label class="block text-sm font-medium mb-1">Color</label>
                                    <input 
                                        type="color"
                                        v-model="tagForm.color"
                                        class="w-full px-1 border rounded-md"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- ACTIONS -->
                    <div class="flex justify-end gap-2">
                        <button
                            class="cursor-pointer rounded-md border px-4 py-2 hover:bg-gray-50"
                            @click="showCreateTagModal = false"
                        >
                            Cancel
                        </button>
    
                        <button
                            class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500"
                            @click="addTag"
                        >
                            Add
                        </button>
                    </div>
                </div>
            </Modal>
            
            <Modal :show="showCreateDateGroupModal" @close="showCreateDateGroupModal = false">
                <div class="space-y-6 w-3xl">
    
                    <h2 class="text-lg font-semibold">Add Date Group</h2>
    
                    <div class="flex max-h-[80vh]">
                        <div class="m-2 w-full">
                            <div class="space-y-4">
                                <!-- TITLE -->
                                <div>
                                    <label class="block text-sm font-medium mb-1">Title</label>
                                    <input
                                        v-model="dateGroupForm.name"
                                        class="w-full rounded-md border px-3 py-2"
                                        placeholder="Date Group Name"
                                    />
                                </div>
                                
                                <!-- COLOR PICKER -->
                                <div>
                                    <label class="block text-sm font-medium mb-1">Color</label>
                                    <input 
                                        type="color"
                                        v-model="dateGroupForm.color"
                                        class="w-full px-1 border rounded-md"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- ACTIONS -->
                    <div class="flex justify-end gap-2">
                        <button
                            class="cursor-pointer rounded-md border px-4 py-2 hover:bg-gray-50"
                            @click="showCreateDateGroupModal = false"
                        >
                            Cancel
                        </button>
    
                        <button
                            class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500"
                            @click="addDateGroup"
                        >
                            Add
                        </button>
                    </div>
                </div>
            </Modal>
        </Modal>
        
    </AppLayout>
</template>
