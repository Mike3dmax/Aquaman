<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('or_number')->nullable()->after('transaction_ref');
            $table->foreignId('collected_by')->nullable()->after('or_number')->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable()->after('collected_by');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['collected_by']);
            $table->dropColumn(['or_number', 'collected_by', 'paid_at']);
        });
    }
};
