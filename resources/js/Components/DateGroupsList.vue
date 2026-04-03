<script setup lang="ts">
    import draggable from 'vuedraggable'
    import type { TimelineEventDateGroup } from '@/types/timeline';

    const props = defineProps<{
        dateGroups: TimelineEventDateGroup[]
    }>();

    const deleteTag = (dateGroup: TimelineEventDateGroup) => {
        if (!confirm('Delete Tag?')) return

        const remove = (nodes: TimelineEventDateGroup[]) => {
            for (let i = nodes.length - 1; i >= 0; i--) {
                if (nodes[i].id === dateGroup.id) {
                    nodes.splice(i, 1)
                }
            }
        }

        remove(props.dateGroups)
        updateIndexes()
    }
    
    const updateIndexes = () => {
        props.dateGroups.forEach((element, index) => {
            element.index = index + 1
        })
    }

</script>

<template>
    <draggable
        :list="dateGroups"
        item-key="id"
        tag="ul"
        group="dateGroups"
        class="space-y-2 p-1 min-h-5 cursor-pointer"
        @update="updateIndexes"
    >
        <template #item="{ element }">
            <li
                class="border rounded-md"
                :style="{
                    backgroundColor: element.color + '20',
                    color: element.color,
                    borderColor: element.color,
                }"
            >
                <div class="flex items-center justify-between p-1" >
                    
                    <div class="flex items-center">
                        <span class="text-sm ms-2 w-4 font-medium">
                            {{ element.index }}
                        </span>
                        |
                        <span class="text-sm ms-2 font-medium">
                            {{ element.name }}
                        </span>
                    </div>

                    <button
                        class="text-xs text-red-500 hover:underline"
                        @click="deleteTag(element)"
                    >
                        Remove
                    </button>
                </div>
            </li>
        </template>
    </draggable>
</template>