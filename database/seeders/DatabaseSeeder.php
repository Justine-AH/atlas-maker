<?php

namespace Database\Seeders;

use App\Models\TimelineEvent;
use App\Models\TimelineEventDate;
use App\Models\TimelineEventDateGroup;
use App\Models\TimelineTag;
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
            'description' => 'A short segment of human history',
            'slug' => 'human-history',
        ]);

        // Event Groups
        $ancient = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Ancient',
            'color' => '#3F3F46', // Stone gray
        ]);

        $bronze = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Bronze Age',
            'parent_id' => $ancient->id,
            'color' => '#B45309', // Bronze
        ]);

        $classical = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Classical Antiquity',
            'parent_id' => $ancient->id,
            'color' => '#1E40AF', // Marble blue
        ]);

        $lateAntiquity = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Late Antiquity',
            'parent_id' => $ancient->id,
            'color' => '#6B21A8', // Imperial purple
        ]);

        $post_classical = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Post-classical',
            'color' => '#1F2937', // Deep slate
        ]);

        $medieval = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Medieval Period',
            'parent_id' => $post_classical->id,
            'color' => '#0F766E', // Dark teal
        ]);

        $renaissance = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Renaissance',
            'parent_id' => $post_classical->id,
            'color' => '#CA8A04', // Renaissance gold
        ]);

        // Secondary Tags (flat)
        $mesopotamia = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Mesopotamia',
            'color' => '#92400E',
        ]);

        $rome = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Rome',
            'color' => '#991B1B',
        ]);

        $england = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'England',
            'color' => '#1D4ED8',
        ]);

        $religion = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Religion',
            'color' => '#7C3AED',
        ]);

        $law = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Law',
            'color' => '#065F46',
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
        $addEvent = function (
            $primaryTag,
            array $secondaryTags,
            $title,
            $body,
            $year
        ) use ($track, $gregorian, $roman, $chinese) {

            $event = TimelineEvent::create([
                'id' => Str::uuid(),
                'track_id' => $track->id,
                'primary_tag_id' => $primaryTag->id,
                'title' => $title,
                'body' => $body,
            ]);

            $allTags = collect([$primaryTag, ...$secondaryTags])
                ->flatMap(function ($tag) {
                    return collect([$tag])->merge($tag->ancestors());
                })
                ->unique('id')
                ->pluck('id')
                ->toArray();

            $event->tags()->attach($allTags);

            // Gregorian
            $event->dates()->create([
                'id' => Str::uuid(),
                'date_group_id' => $gregorian->id,
                'year' => $year,
            ]);

            if ($year >= -753 && $year <= 1453) {
                $event->dates()->create([
                    'id' => Str::uuid(),
                    'date_group_id' => $roman->id,
                    'year' => $year - 753,
                ]);
            }

            if ($year >= -221) {
                $event->dates()->create([
                    'id' => Str::uuid(),
                    'date_group_id' => $chinese->id,
                    'year' => $year + 221,
                ]);
            }
        };

        // Bronze Age
        $addEvent(
            $bronze,
            [$mesopotamia, $law],
            'Code of Hammurabi',
            'One of the earliest written legal codes in Mesopotamia.',
            -1754
        );

        $addEvent(
            $bronze,
            [$religion],
            'Bronze Age Collapse',
            'Widespread societal collapse across the Eastern Mediterranean.',
            -1200
        );

        // Classical Antiquity
        $addEvent(
            $classical,
            [$rome, $law],
            'Foundation of the Roman Republic',
            'Rome transitions from monarchy to republic.',
            -509
        );

        $addEvent(
            $classical,
            [$rome],
            'Birth of Alexander the Great',
            'Future conqueror of the Persian Empire.',
            -356
        );

        $addEvent(
            $classical,
            [$rome],
            'Assassination of Julius Caesar',
            'Political crisis that reshaped Rome.',
            -44
        );

        $addEvent(
            $classical,
            [$religion],
            'Birth of Jesus',
            'Central figure of Christianity.',
            0
        );

        // Late Antiquity
        $addEvent(
            $lateAntiquity,
            [$religion],
            'Edict of Milan',
            'Christianity legalized in the Roman Empire.',
            313
        );

        $addEvent(
            $lateAntiquity,
            [$religion],
            'Council of Nicaea',
            'First ecumenical council of Christianity.',
            325
        );

        $addEvent(
            $lateAntiquity,
            [$rome],
            'Fall of Western Roman Empire',
            'Deposition of Romulus Augustulus.',
            476
        );

        // Medieval
        $addEvent(
            $medieval,
            [$england],
            'Coronation of Charlemagne',
            'Formation of the Holy Roman Empire.',
            800
        );

        $addEvent(
            $medieval,
            [$england],
            'Norman Conquest of England',
            'Battle of Hastings reshapes England.',
            1066
        );

        $addEvent(
            $medieval,
            [$england, $law],
            'Magna Carta Signed',
            'Limitation of royal authority in England.',
            1215
        );

        // Renaissance
        $addEvent(
            $renaissance,
            [],
            'Leonardo da Vinci Born',
            'Polymath of the Italian Renaissance.',
            1452
        );

        $addEvent(
            $renaissance,
            [],
            'Fall of Constantinople',
            'Ottoman conquest reshapes European trade routes.',
            1453
        );

        $addEvent(
            $renaissance,
            [$religion],
            'Martin Luther’s 95 Theses',
            'Beginning of the Protestant Reformation.',
            1517
        );
    }

}
