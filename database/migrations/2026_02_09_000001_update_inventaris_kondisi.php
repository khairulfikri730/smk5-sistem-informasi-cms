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
     * Updates the kondisi values in inventaris table to use 5-tier condition status.
     */
    public function up(): void
    {
        if (!Schema::hasTable('inventaris')) {
            return;
        }

        // Update existing values to match new enum format
        DB::statement("UPDATE inventaris SET kondisi = 'baik' WHERE kondisi = 'Baik' OR kondisi = 'BAIK'");
        DB::statement("UPDATE inventaris SET kondisi = 'rusak_ringan' WHERE kondisi = 'Rusak Ringan' OR kondisi = 'rusak ringan'");
        DB::statement("UPDATE inventaris SET kondisi = 'rusak_berat' WHERE kondisi = 'Rusak Berat' OR kondisi = 'rusak berat'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('inventaris')) {
            return;
        }

        // Revert back to old format
        DB::statement("UPDATE inventaris SET kondisi = 'Baik' WHERE kondisi IN ('baik_sekali', 'baik')");
        DB::statement("UPDATE inventaris SET kondisi = 'Rusak Ringan' WHERE kondisi IN ('rusak_ringan', 'rusak_sedang')");
        DB::statement("UPDATE inventaris SET kondisi = 'Rusak Berat' WHERE kondisi = 'rusak_berat'");
    }
};
