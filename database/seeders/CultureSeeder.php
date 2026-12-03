<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Sham el-Nessim'],
            [
                'title' => 'Sham el-Nessim',
                'happened_on' => 'Monday after Coptic Easter',
                'place' => 'Egypt',
                'summary' => 'A spring day outdoors, with salted fish and onion. The Monday depends on the Coptic date.',
                'practice' => 'Do not fix it to a Gregorian day in this app until the year\'s Easter is published.',
                'source' => 'Egyptian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Dates at iftar'],
            [
                'title' => 'Dates at iftar',
                'happened_on' => 'Maghrib',
                'place' => 'A fasting house',
                'summary' => 'The fast often opens on dates and water, then the meal the country cooks.',
                'practice' => 'Moroccan harira, Egyptian ful, and Gulf thareed are different soups and stews.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Haft-sin'],
            [
                'title' => 'Haft-sin',
                'happened_on' => 'The equinox table',
                'place' => 'Iran',
                'summary' => 'Seven things beginning with S in Persian: sprouts, apples, garlic, and the rest of the family\'s set.',
                'practice' => 'The mirror and the book are part of many tables. Confirm before you buy a printed kit.',
                'source' => 'Nowruz custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'What a wedding asks'],
            [
                'title' => 'What a wedding asks',
                'happened_on' => 'The invitation',
                'place' => 'The Middle East is not one tailor',
                'summary' => 'A white gown, a caftan, a thobe, and a decorated dress can all be correct. The city decides.',
                'practice' => 'Read the invitation. Do not ship one beige abaya as the region\'s uniform.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Maqam'],
            [
                'title' => 'Maqam',
                'happened_on' => 'A mode, not a song',
                'place' => 'Arab, Turkish, and Persian music',
                'summary' => 'A maqam is a path of notes. The oud, the nay, and the setar do not play the same repertoire.',
                'practice' => 'Name the instrument and the tradition.',
                'source' => 'Music practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A thousand nights, one tale'],
            [
                'title' => 'A thousand nights, one tale',
                'happened_on' => 'For children',
                'place' => 'Arabic story tradition',
                'summary' => 'Shahrazad tells stories to stay alive. Pick one short public tale, such as the fisherman, and stop.',
                'practice' => 'Do not paste a modern translation.',
                'source' => 'Public tale tradition',
            ]
        );
    }
}
