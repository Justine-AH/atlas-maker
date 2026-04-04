export interface TimelineEvent {
    id: string;
    title: string;
    body: string;

    dates: TimelineEventDate[];
    primaryTag?: TimelineEventTags;
    tags?: TimelineEventTags[];
    temp?: boolean;
    _deleted?: boolean;
}

export interface TimelineEventDate {
    year: number;
    month?: number;
    day?: number;
    dateGroup: TimelineEventDateGroup;
}

export interface TimelineEventDateGroup {
    id: string;
    name: string;
    color: string;
    description?: string;
    index: number;
}

export interface TimelineEventTags {
    id: string;
    name: string;
    parentId?: string;
    color: string;
    children: TimelineEventTags[];
}

export interface TimelineTrack {
    id: string;
    name: string;
    slug: string;
    description: string;
    tags: TimelineEventTags[];
    dateGroups: TimelineEventDateGroup[];
    events: TimelineEvent[];
}

export interface TimelineTrackList {
    id: string;
    name: string;
    description: string;
    slug: string;
}
