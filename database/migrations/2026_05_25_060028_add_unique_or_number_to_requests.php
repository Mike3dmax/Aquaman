<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `requests` ADD UNIQUE INDEX `requests_or_number_unique` (`or_number`)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `requests` DROP INDEX `requests_or_number_unique`');
    }
};
