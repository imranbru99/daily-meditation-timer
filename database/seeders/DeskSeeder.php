<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ZazenSit::query()->updateOrCreate(
            ['sit_label' => 'Sit 1'],
            [
                'sit_label' => 'Sit 1',
                'sat_on' => '2026-12-02',
                'minutes' => 3,
                'hall_name' => 'Hall 1',
                'stayed' => true,
                'posture' => 'burmese',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ZazenSit::query()->updateOrCreate(
            ['sit_label' => 'Sit 2'],
            [
                'sit_label' => 'Sit 2',
                'sat_on' => '2026-12-03',
                'minutes' => 7,
                'hall_name' => 'Hall 2',
                'stayed' => false,
                'posture' => 'seiza',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ZazenSit::query()->updateOrCreate(
            ['sit_label' => 'Sit 3'],
            [
                'sit_label' => 'Sit 3',
                'sat_on' => '2026-12-04',
                'minutes' => 11,
                'hall_name' => 'Hall 3',
                'stayed' => true,
                'posture' => 'chair',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Zazentime Center',
                'reach' => 'desk1@daily-meditation-timer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Zazentime Center',
                'reach' => 'desk2@daily-meditation-timer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Zazentime Center',
                'reach' => 'desk3@daily-meditation-timer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
