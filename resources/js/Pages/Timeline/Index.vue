<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3'
    import { marked } from 'marked'
    import { ref } from 'vue'
    import Modal from '@/Components/Modal.vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import type { TimelineTrackList } from '@/types/timeline'

    const ziggyRoute = route
    const props = defineProps<{
        tracklist: TimelineTrackList[]
    }>()

    const renderMarkdown = (text: string) => {
        if (text == null){
            return text
        }
        return marked.parse(text)
    }

    const showCreateModal = ref(false)

    const form = useForm({
        name: ''
    })

    const submitTrack = () => {
        form.post(ziggyRoute('timeline.store'), {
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
            <div class="flex items-center justify-end mb-6">
                <button
                    @click="showCreateModal = true"
                    class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 transition"
                >
                    New Track
                </button>
            </div>
            <div 
                v-if="props.tracklist.length > 0"
                class="space-y-6"
            >
                <div
                    v-for="track in props.tracklist"
                    :key="track.id"
                    @click="$inertia.visit(ziggyRoute('timeline.show', track.slug))"
                    class="bg-white border rounded-xl p-6 shadow-sm hover:bg-gray-100 cursor-pointer"
                >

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
                class="border border-dashed rounded-xl py-16 text-center bg-gray-50"
            >
                <p class="text-lg font-semibold text-gray-700">
                    No Tracks
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Add add tracks to start building timelines.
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