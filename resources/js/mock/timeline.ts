import type { TimelineTrack } from '@/types/timeline'

export const mockTimeline: TimelineTrack[] = [
    {
        id: 'main',
        name: 'Main Timeline',
        groups: [
            { id: 'age-of-kings', name: 'Age of Kings' },
            { id: 'war-of-ashes', name: 'War of Ashes', parentId: 'age-of-kings' },
        ],
        dateGroups: [
            { id: 'age-of-kings', name: 'Age of Kings' },
            { id: 'war-of-ashes', name: 'War of Ashes', parentId: 'age-of-kings' },
        ],
        events: [
            {
                id: '1',
                title: 'Coronation of Ardyn',
                body: 'Ardyn is crowned king.',
                dates: [
                    { 
                        setting: "Imperial", 
                        color: "#F54927", 
                        day: 30,
                        month: 11,
                        year: 1205, 
                        index: 2, 
                        groupId: 'age-of-kings'
                    },
                    { 
                        setting: "Divine Calendar", 
                        color: "#2773F5", 
                        year: 47, 
                        index: 1, 
                        groupId: 'war-of-ashes'
                    }
                ],
                groupId: 'age-of-kings',
            },
            {
                id: '2',
                title: 'War of Ashes Begins',
                body: 
`The coronation of **Ardyn Valeris** marks the beginning of a new era.

This event changes the political landscape of the realm.

* The High Houses pledge allegiance  
* The Eastern Marches revolt  
* Trade routes reopen  

> \"A crown is not a symbol of power — it is a burden of destiny.\"
`,
                dates: [
                    { 
                        setting: "Imperial", 
                        color: "#F54927", 
                        day: 5,
                        month: 11,
                        year: 1204, 
                        index: 2, 
                        groupId: 'age-of-kings'
                    },
                    { setting: "Divine Calendar", color: "#2773F5", year: 46, index: 1, groupId: 'war-of-ashes'}
                ],
                groupId: 'war-of-ashes',
            },
        ],
    },
]