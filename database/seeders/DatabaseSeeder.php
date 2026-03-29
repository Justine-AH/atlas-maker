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
        $premodern = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Pre-Modern',
            'color' => '#B43F46', // Stone gray
        ]);

        $ancient = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'parent_id' => $premodern->id,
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

        // 
        // 
        // 

        $track = TimelineTrack::create([
            'id' => Str::uuid(),
            'name' => 'Europe (0–1453)',
            'description' => 'European history from the early Roman Empire to the fall of Constantinople',
            'slug' => 'europe-0-1453',
        ]);

        // === TAGS ===

        $antiquity = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Late Antiquity',
            'color' => '#6B21A8',
        ]);

        $migration = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Migration Period',
            'color' => '#92400E',
        ]);

        $medieval = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Medieval Period',
            'color' => '#0F766E',
        ]);

        $highMedieval = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'parent_id' => $medieval->id,
            'name' => 'High Middle Ages',
            'color' => '#065F46',
        ]);

        $lateMedieval = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'parent_id' => $medieval->id,
            'name' => 'Late Middle Ages',
            'color' => '#1F2937',
        ]);

        // Secondary
        $rome = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Rome',
            'color' => '#991B1B',
        ]);

        $byzantium = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Byzantium',
            'color' => '#1E40AF',
        ]);

        $france = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Francia',
            'color' => '#1D4ED8',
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

        $war = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'War',
            'color' => '#374151',
        ]);

        $law = TimelineTag::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'Law',
            'color' => '#154268',
        ]);

        // === DATE GROUPS ===

        $gregorian = TimelineEventDateGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'AD',
            'index' => 1,
            'color' => '#2563EB'
        ]);

        $auc = TimelineEventDateGroup::create([
            'id' => Str::uuid(),
            'track_id' => $track->id,
            'name' => 'AUC',
            'index' => 2,
            'color' => '#B91C1C'
        ]);

        // === HELPER ===

        $addEvent = function ($primaryTag, $secondaryTags, $title, $body, $year)
        use ($track, $gregorian, $auc) {

            $event = TimelineEvent::create([
                'id' => Str::uuid(),
                'track_id' => $track->id,
                'primary_tag_id' => $primaryTag->id,
                'title' => $title,
                'body' => $body,
            ]);

            $allTags = collect([$primaryTag, ...$secondaryTags])
                ->flatMap(fn($tag) => collect([$tag])->merge($tag->ancestors()))
                ->unique('id')
                ->pluck('id')
                ->toArray();

            $event->tags()->attach($allTags);

            // AD
            $event->dates()->create([
                'id' => Str::uuid(),
                'date_group_id' => $gregorian->id,
                'year' => $year,
            ]);

            // AUC
            $event->dates()->create([
                'id' => Str::uuid(),
                'date_group_id' => $auc->id,
                'year' => $year + 753,
            ]);
        };

        // === EVENTS ===

        // Late Antiquity
        $addEvent($antiquity, [$rome, $religion], 'Edict of Milan', 'Christianity legalized.', 313);
        $addEvent($antiquity, [$rome, $religion], 'Council of Nicaea', 'Defines Christian orthodoxy.', 325);
        $addEvent($antiquity, [$rome], 'Division of Roman Empire', 'East and West split.', 395);
        $addEvent($antiquity, [$rome, $war], 'Sack of Rome', 'Visigoths sack Rome.', 410);
        $addEvent($antiquity, [$rome], 'Fall of Western Roman Empire', 'End of Western Rome.', 476);

        // Migration Period
        $addEvent($migration, [$war], 'Battle of Adrianople', 'Roman defeat by Goths.', 378);
        $addEvent($migration, [$france], 'Rise of the Franks', 'Frankish consolidation.', 481);
        $addEvent($migration, [$france, $religion], 'Clovis Converts', 'Franks adopt Christianity.', 496);

        // Early Medieval
        $addEvent($medieval, [$religion], 'Gregory the Great', 'Papal reforms.', 590);
        $addEvent($medieval, [$byzantium, $religion], 'Iconoclasm Begins', 'Religious conflict in Byzantium.', 726);

        // High Middle Ages
        $addEvent($highMedieval, [$france], 'Coronation of Charlemagne', 'Holy Roman Empire begins.', 800);
        $addEvent($highMedieval, [$england, $war], 'Norman Conquest', 'Battle of Hastings.', 1066);
        $addEvent($highMedieval, [$religion, $war], 'First Crusade', 'Crusaders capture Jerusalem.', 1099);
        $addEvent($highMedieval, [$england, $law], 'Magna Carta', 'Limits royal power.', 1215);

        // Late Middle Ages
        $addEvent($lateMedieval, [$war], 'Hundred Years War Begins', 'England vs France.', 1337);
        $addEvent($lateMedieval, [$religion], 'Black Death', 'Devastating plague in Europe.', 1347);
        $addEvent($lateMedieval, [$france, $war], 'Joan of Arc Campaigns', 'French revival.', 1429);
        $addEvent($lateMedieval, [$byzantium, $war], 'Fall of Constantinople', 'Ottoman conquest.', 1453);
    }
}
