<script setup lang="ts">
    import { ref, computed } from 'vue'
    import type { TimelineEventTags } from '@/types/timeline'

    const props = withDefaults(defineProps<{
        tag: TimelineEventTags
        level: number
    }>(), {
        level: 1
    })

    const isOpen = ref(true)

    const hasChildren = computed(() =>
        props.tag.children && props.tag.children.length > 0
    )

    const toggle = () => {
        if (hasChildren.value) {
            isOpen.value = !isOpen.value
        }
    }
</script>

<template>
    <div>
        <div
            class="flex items-center justify-between rounded-md border px-3 py-2"
            :style="{
                backgroundColor: tag.color + '20',
                color: tag.color,
                borderColor: tag.color,
                marginLeft: level * 32 + 'px'
            }"
            @click.stop="toggle"
        >
            <div class="flex items-center gap-2">

                <!-- Collapse Arrow -->
                <button
                    class="text-xs w-2"
                >
                    <span
                        v-if="hasChildren"
                        class="inline-block transition-transform"
                        :class="{ 'rotate-90': isOpen }"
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
                    {{ tag.name }}
                </span>
            </div>

            <button
                class="text-xs text-red-500 hover:underline"
            >
                Remove
            </button>
        </div>

        <!-- Children -->
        <Transition 
            enter-active-class="transition-all duration-150 ease-in-out"
            enter-from-class="opacity-0 -translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition-all duration-150 ease-in-out"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-1"
        >
            <div v-if="isOpen">
                <TagTreeItem
                    class="pt-2"
                    v-for="child in tag.children"
                    :key="child.id"
                    :tag="child"
                    :level="level + 1"
                />
            </div>
        </Transition>
    </div>
</template>