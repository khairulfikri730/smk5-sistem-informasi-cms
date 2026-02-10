<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Using raw SQL to avoid doctrine/dbal dependency issues
        // Change waktu column from TIME to VARCHAR to allow ranges like "08:00 - 10:00"
        DB::statement("ALTER TABLE pinjam_labor MODIFY waktu VARCHAR(50) NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to TIME (Note: Data might be truncated if it contains ranges)
        try {
            DB::statement("ALTER TABLE pinjam_labor MODIFY waktu TIME NOT NULL");
        } catch (\Exception $e) {
            // Ignore error if data cannot be converted back
        }
    }
};
