<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('magang_siswa', function (Blueprint $table) {
            // Add opening_id column if not exists
            if (!Schema::hasColumn('magang_siswa', 'opening_id')) {
                // Determine after which column to add
                $after = Schema::hasColumn('magang_siswa', 'perusahaan_id') ? 'perusahaan_id' : 'id';
                $table->unsignedBigInteger('opening_id')->nullable()->after($after);
                
                // Add foreign key constraint
                $table->foreign('opening_id')
                      ->references('id')
                      ->on('magang_openings')
                      ->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('magang_siswa', function (Blueprint $table) {
            if (Schema::hasColumn('magang_siswa', 'opening_id')) {
                // Drop foreign key if exists
                // Note: Getting FK name is hard, assuming standard naming or checking
                // safely drop column drops FK too usually in MySQL if consistent
                $table->dropForeign(['opening_id']);
                $table->dropColumn('opening_id');
            }
        });
    }
};