<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * In the new architecture, child_id is ALWAYS required in child_weights
     * because records are ONLY created when a user selects a child at runtime.
     * The temporary buffer (device_readings table) stores raw data without child_id.
     *
     * child_id was already added by 2026_06_23_114717_add_child_id_to_child_weights_table
     * so we only need to enforce NOT NULL.
     */
    public function up(): void
    {
        // First update any NULL child_id rows to use a valid child (or delete orphaned records)
        // This ensures the NOT NULL constraint doesn't fail on existing data.
        DB::statement('UPDATE child_weights SET child_id = (SELECT MIN(id) FROM children) WHERE child_id IS NULL');

        // Drop the foreign key and modify column
        Schema::table('child_weights', function (Blueprint $table) {
            $table->dropForeign(['child_id']);
        });

        DB::statement('ALTER TABLE child_weights MODIFY child_id BIGINT UNSIGNED NOT NULL');

        Schema::table('child_weights', function (Blueprint $table) {
            $table->foreign('child_id')
                  ->references('id')
                  ->on('children')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('child_weights', function (Blueprint $table) {
            $table->dropForeign(['child_id']);
        });

        DB::statement('ALTER TABLE child_weights MODIFY child_id BIGINT UNSIGNED NULL');

        Schema::table('child_weights', function (Blueprint $table) {
            $table->foreign('child_id')
                  ->references('id')
                  ->on('children')
                  ->nullOnDelete();
        });
    }
};