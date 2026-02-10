<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLaborAndKelasToLaporanKerusakan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            $table->foreignId('labor_id')->nullable()->after('inventaris_id')->constrained('labor')->onDelete('set null');
            $table->string('kelas')->nullable()->after('labor_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            $table->dropForeign(['labor_id']);
            $table->dropColumn(['labor_id', 'kelas']);
        });
    }
}
