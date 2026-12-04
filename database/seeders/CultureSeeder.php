<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ask which calendar'],
            [
                'title' => 'Ask which calendar',
                'happened_on' => 'Before you send a greeting',
                'place' => 'A mixed city',
                'summary' => 'A colleague may keep Diwali, Eid, Christmas, or none. The office party is not their feast.',
                'practice' => 'Ask. Then write the date they gave you.',
                'source' => 'Workplace custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The pattern has an owner'],
            [
                'title' => 'The pattern has an owner',
                'happened_on' => 'Worldwide',
                'place' => 'Workshops',
                'summary' => 'A motif can be a clan\'s. Buying a tourist copy is not the same as commissioning a maker.',
                'practice' => 'Name the maker.',
                'source' => 'Craft ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A tree with permission'],
            [
                'title' => 'A tree with permission',
                'happened_on' => 'Living people',
                'place' => 'Global',
                'summary' => 'Birth dates of living people are private.',
                'practice' => 'Store the dead in detail only when the family has published them. Mark samples as samples.',
                'source' => 'Archive practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'No global cure'],
            [
                'title' => 'No global cure',
                'happened_on' => 'Every tradition page',
                'place' => 'Global',
                'summary' => 'This hub does not compare remedies and does not tell anyone what to take.',
                'practice' => 'Culture only.',
                'source' => 'Not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Learn the name'],
            [
                'title' => 'Learn the name',
                'happened_on' => 'One dance',
                'place' => 'Global',
                'summary' => 'If you cannot name the people and the occasion, it is not ready for the desk.',
                'practice' => 'One card.',
                'source' => 'Dance ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Exchange, not extraction'],
            [
                'title' => 'Exchange, not extraction',
                'happened_on' => 'A tandem',
                'place' => 'Two speakers',
                'summary' => 'Each person brings their language. Neither is the content for the other to sell.',
                'practice' => 'Credit the speaker.',
                'source' => 'Language-exchange custom',
            ]
        );
    }
}
