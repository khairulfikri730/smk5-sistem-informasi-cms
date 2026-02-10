<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('magang_siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('magang_siswa', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('magang_siswa', 'opening_id')) {
                // Note: previous migration 071323 might have added it.
                // If so, we skip. If not, we add it. 
                // But this file seems to DUPLICATE adding opening_id?
                // 2025_05_13_071323 adds opening_id.
                // 2025_05_13_add_columns... adds opening_id too.
                // We should check first.
                $after = Schema::hasColumn('magang_siswa', 'perusahaan_id') ? 'perusahaan_id' : 'id';
                $table->unsignedBigInteger('opening_id')->nullable()->after($after);
            }
            if (!Schema::hasColumn('magang_siswa', 'email')) {
                $table->string('email')->nullable()->after('nama');
            }
            if (!Schema::hasColumn('magang_siswa', 'no_hp')) {
                $table->string('no_hp')->nullable(); // after email usually
            }
        });
    }

    public function down()
    {
        Schema::table('magang_siswa', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('magang_siswa', 'user_id')) $cols[] = 'user_id';
            if (Schema::hasColumn('magang_siswa', 'opening_id')) $cols[] = 'opening_id';
            if (Schema::hasColumn('magang_siswa', 'email')) $cols[] = 'email';
            if (Schema::hasColumn('magang_siswa', 'no_hp')) $cols[] = 'no_hp';
            
            if (!empty($cols)) $table->dropColumn($cols);
        });
    }
};