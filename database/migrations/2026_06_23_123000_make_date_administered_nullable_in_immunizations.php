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
     * date_administered should be NULLABLE because:
     * - "scheduled" immunizations haven't been administered yet
     * - Auto-generated next-dose records have no admin date
     * - Only "administered" records need a date_administered
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE immunizations MODIFY date_administered DATE NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Set any null values to a default before making NOT NULL
        DB::statement('UPDATE immunizations SET date_administered = CURDATE() WHERE date_administered IS NULL');
        DB::statement('ALTER TABLE immunizations MODIFY date_administered DATE NOT NULL');
    }
};