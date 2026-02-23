export interface TimelineEvent {
    id: string
    title: string
    body: string

    dates: EventDate[]
    groupId?: string
}

export interface EventDate {
    setting: string
    index: number
    groupId: string
    year: number
    month?: number
    day?: number
    reverseYear?: boolean
    color: string
}

export interface DateGroup {
    id: string
    name: string
    description?: string
}

export interface TimelineGroup {
    id: string
    name: string
    parentId?: string
}

export interface TimelineTrack {
    id: string
    name: string
    groups: TimelineGroup[]
    dateGroups: TimelineGroup[]
    events: TimelineEvent[]
}