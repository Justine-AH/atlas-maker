export interface TimelineEvent {
    id: string
    title: string
    body: string

    dates: TimelineEventDate[]
    groupId?: string
    primaryTag?: TimelineEventGroup
    tags?: TimelineEventGroup[]
}

export interface TimelineEventDate {
    groupId: string
    year: number
    month?: number
    day?: number
    dateGroup: TimelineEventDateGroup
}

export interface TimelineEventDateGroup {
    id: string
    name: string
    color: string
    description?: string
    index: number
}

export interface TimelineEventGroup {
    id: string
    name: string
    parentId?: string
    color: string
}

export interface TimelineTrack {
    id: string
    name: string
    groups: TimelineEventGroup[]
    dateGroups: TimelineEventDateGroup[]
    events: TimelineEvent[]
}