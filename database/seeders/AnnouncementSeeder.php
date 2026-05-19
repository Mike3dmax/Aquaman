<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $existing = DB::table('announcements')->where('title', 'Barangay Clean-Up Drive Schedule')->first();
        if (!$existing) {
            DB::table('announcements')->insert([
                'title' => 'Barangay Clean-Up Drive Schedule',
                'body' => 'Please be informed that the monthly clean-up drive will be held on Saturday, June 15, 2026. All residents are requested to participate. Meeting point is at the Barangay Hall at 6:00 AM.',
                'published_at' => $now->copy()->subDays(2),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $existing = DB::table('announcements')->where('title', 'Online Document Request System Now Available')->first();
        if (!$existing) {
            DB::table('announcements')->insert([
                'title' => 'Online Document Request System Now Available',
                'body' => 'We are pleased to announce that our digital document request system is now live! Residents can now request barangay clearances and certificates online without visiting the hall. Register now to get started.',
                'published_at' => $now->copy()->subDays(5),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $existing = DB::table('announcements')->where('title', 'Free Medical Mission this July')->first();
        if (!$existing) {
            DB::table('announcements')->insert([
                'title' => 'Free Medical Mission this July',
                'body' => 'In partnership with the City Health Office, we will be conducting a free medical mission on July 20, 2026. Services include free check-ups, dental consultation, and medicine distribution. First come, first served.',
                'published_at' => $now->copy()->subDays(7),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
