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
        Schema::table('todos', function (Blueprint $table) {
            $table->date('scheduled_date')->nullable()->after('priority');
            $table->datetime('deadline')->nullable()->after('scheduled_date');
            $table->boolean('reminder_sent')->default(false)->after('deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn(['scheduled_date', 'deadline', 'reminder_sent']);
        });
    }
};
