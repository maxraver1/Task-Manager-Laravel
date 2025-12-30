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
        Schema::table('tasks', function (Blueprint $table) {
            // Eisenhower Matrix: important (boolean) and urgent (boolean)
            $table->boolean('is_important')->default(false)->after('is_completed');
            $table->boolean('is_urgent')->default(false)->after('is_important');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['is_important', 'is_urgent']);
        });
    }
};
