<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixPinjamLaborRelationships extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pinjam_labor', function (Blueprint $table) {
            // Relasi ke tabel labor (ruangan fisik)
            $table->foreignId('labor_id')->nullable()->after('laboratorium_id')->constrained('labor')->nullOnDelete();
        });

        // Make laboratorium_id nullable using raw SQL to avoid doctrine/dbal dependency
        // We need to check if we are using MySQL
        DB::statement('ALTER TABLE pinjam_labor MODIFY COLUMN laboratorium_id BIGINT UNSIGNED NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pinjam_labor', function (Blueprint $table) {
            $table->dropForeign(['labor_id']);
            $table->dropColumn(['labor_id']);
            
            // Note: Cannot easily revert nullable change without doctrine/dbal usually, 
            // but we can try to make it required again if data allows.
            // For now, we leave it nullable in rollback or just ignore.
        });
    }
}
