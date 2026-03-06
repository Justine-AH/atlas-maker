<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { router } from '@inertiajs/vue3'
    import { marked } from 'marked';
    import { ref } from 'vue';
    import Modal from '@/Components/Modal.vue';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import type { TimelineTrackList } from '@/types/timeline';

    const ziggyRoute = route;
    const props = defineProps<{
        tracklist: TimelineTrackList[];
    }>();

    const renderMarkdown = (text: string) => {
        if (text == null) {
            return text;
        }
        return marked.parse(text);
    };

    const showCreateModal = ref(false);

    const form = useForm({
        name: '',
    });

    const submitTrack = () => {
        form.post(ziggyRoute('timeline.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showCreateModal.value = false;
                form.reset();
            },
        });
    };

    const openDropdown = ref<string | null>(null)

    const toggleDropdown = (id: string) => {
        openDropdown.value =
            openDropdown.value === id ? null : id
    }

    const goToEdit = (slug: string) => {
        openDropdown.value = null
        router.visit(ziggyRoute('timeline.edit', slug))
    }

    const deleteTrack = (slug: string) => {
        openDropdown.value = null
        if (!confirm('Delete this track?')) return

        router.delete(ziggyRoute('timeline.destroy', slug))
    }
</script>

<template>
    <AppLayout>
        <template #title>Timeline</template>

        <div>
            <div class="mb-6 flex items-center justify-end">
                <button
                    @click="showCreateModal = true"
                    class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white transition hover:bg-blue-700"
                >
                    New Track
                </button>
            </div>
            <div v-if="props.tracklist.length > 0" class="space-y-6">
                <div
                    v-for="track in props.tracklist"
                    :key="track.id"
                    class="relative cursor-pointer rounded-xl border bg-white p-6 shadow-sm hover:bg-gray-100"
                    @click="$inertia.visit(ziggyRoute('timeline.show', track.slug))"
                >
                    <div class="absolute top-4 right-4" @click.stop>
                        <button
                            @click="toggleDropdown(track.id)"
                            class="rounded-md p-1 text-gray-500 hover:bg-gray-200"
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
                            v-if="openDropdown === track.id"
                            class="absolute right-0 mt-2 w-40 rounded-md border bg-white shadow-lg overflow-hidden"
                        >
                            <button
                                class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100"
                                @click="goToEdit(track.slug)"
                            >
                                Edit
                            </button>

                            <button
                                class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50"
                                @click="deleteTrack(track.slug)"
                            >
                                Delete
                            </button>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold">
                        {{ track.name }}
                    </h3>

                    <div
                        class="prose prose-sm mt-2 text-gray-700"
                        v-html="renderMarkdown(track.description)"
                    ></div>
                </div>
            </div>
            <div
                v-else
                class="rounded-xl border border-dashed bg-gray-50 py-16 text-center"
            >
                <p class="text-lg font-semibold text-gray-700">No Tracks</p>
                <p class="mt-2 text-sm text-gray-500">
                    Add add tracks to start building timelines.
                </p>
            </div>
        </div>

        <Modal :show="showCreateModal" @close="showCreateModal = false">
            <h2 class="mb-4 text-lg font-semibold">Create Track</h2>

            <input
                v-model="form.name"
                class="mb-4 w-full rounded-md border px-3 py-2"
                placeholder="Track name"
            />

            <div v-if="form.errors.name" class="mt-1 text-sm text-red-500">
                {{ form.errors.name }}
            </div>

            <div class="flex justify-end gap-2">
                <button
                    class="cursor-pointer rounded-md border px-4 py-2 hover:bg-gray-50"
                    @click="showCreateModal = false"
                >
                    Cancel
                </button>
                <button
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500"
                    @click="submitTrack"
                >
                    Create
                </button>
            </div>
        </Modal>
    </AppLayout>
</template>
