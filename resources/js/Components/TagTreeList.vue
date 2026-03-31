<script setup lang="ts">
    import { ref } from 'vue';
    import draggable from 'vuedraggable'
    import type { TimelineEventTags } from '@/types/timeline';

    const props = defineProps<{
        tagTree: TimelineEventTags[]
    }>();

    const tagTree = ref<TimelineEventTags[]>(props.tagTree)

    const openMap = ref<Record<string, boolean>>({})

    const isOpen = (tag: TimelineEventTags) => {
        return openMap.value[tag.id] ?? true
    }

    const toggle = (tag: TimelineEventTags) => {
        if (!tag.children?.length) return

        openMap.value[tag.id] = !openMap.value[tag.id]
    }

    const deleteTag = (tag: TimelineEventTags) => {
        // todo: made a better warning that all children a dropped
        if (!confirm('Delete Tag?')) return

        const remove = (nodes: TimelineEventTags[]): TimelineEventTags[] =>
            nodes
                .filter(n => n.id !== tag.id)
                .map(n => ({
                    ...n,
                    children: remove(n.children ?? [])
                }))

        tagTree.value = remove(tagTree.value)
    }

</script>

<template>
    <draggable
        :list="tagTree"
        item-key="id"
        tag="ul"
        group="tags"
        class="space-y-2 p-1 min-h-5"
        :swapThreshold="0.65"
        :invertSwap="true"
    >
        <template #item="{ element }">
            <li
                class="border rounded-md"
                :style="{
                    backgroundColor: element.color + '20',
                    color: element.color,
                    borderColor: element.color,
                }"
                @click.stop="toggle(element)"
            >
                <div class="flex items-center justify-between p-1" >
                    
                    <div class="flex items-center gap-2">

                        <!-- Collapse Arrow -->
                        <button
                            class="text-xs w-2"
                        >
                            <span
                                v-if="element.children.length > 0"
                                class="inline-block transition-transform"
                                :class="{ 'rotate-90': isOpen(element) }"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    viewBox="0 0 15 20"
                                    fill="currentColor"
                                >
                                    <path
                                        d="M6 4l8 6-8 6V4z"
                                    />
                                </svg>
                            </span>
                        </button>

                        <span class="text-sm ms-2 font-medium">
                            {{ element.name }}
                        </span>
                    </div>

                    <button
                        class="text-xs text-red-500 hover:underline"
                        @click.stop="deleteTag(element)"
                    >
                        Remove
                    </button>
                </div>
                <div 
                    class="ps-4"
                >
                    <TagTreeList 
                        v-show="isOpen(element)"
                        :tagTree="element.children"
                    />
                </div>
            </li>
        </template>
    </draggable>
</template>