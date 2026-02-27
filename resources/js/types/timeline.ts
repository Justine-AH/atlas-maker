export interface TimelineEvent {
    id: string
    title: string
    body: string

    dates: TimelineEventDate[]
    groupId?: string
}

export interface TimelineEventDate {
    setting: string
    index: number
    groupId: string
    year: number
    month?: number
    day?: number
    reverseYear?: boolean
    color: string
}

export interface TimelineEventDateGroup {
    id: string
    name: string
    description?: string
}

export interface TimelineEventGroup {
    id: string
    name: string
    parentId?: string
}

export interface TimelineTrack {
    id: string
    name: string
    groups: TimelineEventGroup[]
    dateGroups: TimelineEventDateGroup[]
    events: TimelineEvent[]
}