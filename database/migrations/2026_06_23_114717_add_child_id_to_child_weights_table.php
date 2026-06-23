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
        Schema::table('child_weights', function (Blueprint $table) {
            // Add child_id foreign key linking to children table
            $table->foreignId('child_id')
                  ->nullable()
                  ->constrained('children')
                  ->nullOnDelete()
                  ->after('id');

            // Add measurement_type for future extensibility (weight, height, muac)
            $table->string('measurement_type', 20)->default('weight')->after('serial_number');

            // Add height and MUAC fields for future use
            $table->decimal('height_cm', 6, 2)->nullable()->after('weight');
            $table->decimal('muac_cm', 5, 2)->nullable()->after('height_cm');

            // Add index for child lookups
            $table->index('child_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('child_weights', function (Blueprint $table) {
            $table->dropForeign(['child_id']);
            $table->dropColumn(['child_id', 'measurement_type', 'height_cm', 'muac_cm']);
        });
    }
};