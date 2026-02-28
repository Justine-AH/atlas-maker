<?php

namespace Database\Seeders;

use App\Models\TimelineEvent;
use App\Models\TimelineEventDate;
use App\Models\TimelineEventDateGroup;
use App\Models\TimelineEventGroup;
use App\Models\TimelineTrack;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $track = TimelineTrack::create([
            'id' => Str::uuid(),
            'name' => 'Human History',
        ]);

        // Event Groups
        $ancient = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Ancient',
            'color' => '#3F3F46', // Stone gray
        ]);

        $bronze = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Bronze Age',
            'parent_id' => $ancient->id,
            'color' => '#B45309', // Bronze
        ]);

        $classical = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Classical Antiquity',
            'parent_id' => $ancient->id,
            'color' => '#1E40AF', // Marble blue
        ]);

        $lateAntiquity = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Late Antiquity',
            'parent_id' => $ancient->id,
            'color' => '#6B21A8', // Imperial purple
        ]);

        $post_classical = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Post-classical',
            'color' => '#1F2937', // Deep slate
        ]);

        $medieval = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Medieval Period',
            'parent_id' => $post_classical->id,
            'color' => '#0F766E', // Dark teal
        ]);

        $renaissance = TimelineEventGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Renaissance',
            'parent_id' => $post_classical->id,
            'color' => '#CA8A04', // Renaissance gold
        ]);

        // Date Groups
        $gregorian = TimelineEventDateGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Gregorian',
            'index' => 1,
            'color' => '#2563EB'
        ]);
            
        $roman = TimelineEventDateGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Roman AUC',
            'index' => 2,
            'color' => '#B91C1C'
        ]);

        $chinese = TimelineEventDateGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Chinese',
            'index' => 3,
            'color' => '#CA8A04'
        ]);

        // Helper
        $addEvent = function ($group, $title, $body, $year) 
        use ($track, $gregorian, $roman, $chinese) {

            $event = TimelineEvent::create([
                'id' => Str::uuid(),
                'track_id' => $track->id,
                'group_id' => $group->id,
                'title' => $title,
                'body' => $body,
            ]);

            // Gregorian
            $event->dates()->create([
                'id' => Str::uuid(),
                'date_group_id' => $gregorian->id,
                'year' => $year,
            ]);

            // Roman AUC (1 AUC = 753 BCE)
            if ($year >= -753 && $year <= 1453) {
                $romanYear = $year - 753;

                $event->dates()->create([
                    'id' => Str::uuid(),
                    'date_group_id' => $roman->id,
                    'year' => $romanYear,
                ]);
            }

            // Chinese Era (Year 1 = 221 BCE)
            if ($year >= -221) {
                $chineseYear = $year + 221;

                $event->dates()->create([
                    'id' => Str::uuid(),
                    'date_group_id' => $chinese->id,
                    'year' => $chineseYear,
                ]);
            }
        };

        // Bronze Age
        $addEvent($bronze, 'Code of Hammurabi',
            'One of the earliest written legal codes in Mesopotamia.',
            -1754);

        $addEvent($bronze, 'Bronze Age Collapse',
            'Widespread societal collapse across the Eastern Mediterranean.',
            -1200);

        // Classical Antiquity
        $addEvent($classical, 'Foundation of the Roman Republic',
            'Rome transitions from monarchy to republic.',
            -509);

        $addEvent($classical, 'Birth of Alexander the Great',
            'Future conqueror of the Persian Empire.',
            -356);

        $addEvent($classical, 'Assassination of Julius Caesar',
            'Political crisis that reshaped Rome.',
            -44);

        // Late Antiquity
        $addEvent($lateAntiquity, 'Edict of Milan',
            'Christianity legalized in the Roman Empire.',
            313);

        $addEvent($lateAntiquity, 'Fall of Western Roman Empire',
            'Deposition of Romulus Augustulus.',
            476);

        // Medieval
        $addEvent($medieval, 'Coronation of Charlemagne',
            'Formation of the Holy Roman Empire.',
            800);

        $addEvent($medieval, 'Norman Conquest of England',
            'Battle of Hastings reshapes England.',
            1066);

        $addEvent($medieval, 'Magna Carta Signed',
            'Limitation of royal authority in England.',
            1215);

        // Renaissance
        $addEvent($renaissance, 'Fall of Constantinople',
            'Ottoman conquest reshapes European trade routes.',
            1453);

        $addEvent($renaissance, 'Martin Luther’s 95 Theses',
            'Beginning of the Protestant Reformation.',
            1517);
    }
}
