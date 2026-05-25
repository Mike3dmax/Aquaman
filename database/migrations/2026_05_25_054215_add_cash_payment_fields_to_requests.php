<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->string('or_number')->nullable()->after('reference_code');
            $table->timestamp('paid_at')->nullable()->after('or_number');
            $table->foreignId('collected_by')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['collected_by']);
            $table->dropColumn(['or_number', 'paid_at', 'collected_by']);
        });
    }
};
