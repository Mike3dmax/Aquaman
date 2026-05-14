<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DocumentTypeSeeder::class,
            UserSeeder::class,
            RequestSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
