<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddLaboratoryRolesToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // For MySQL, we need to modify the enum to add new values
        // Current values: 'admin', 'guru', 'siswa' + existing added roles
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM(
            'admin',
            'guru', 
            'siswa',
            'super_admin',
            'admin_ppdb',
            'admin_sa',
            'admin_perpus',
            'admin_lab',
            'admin_magang',
            'wakil_perusahaan',
            'teknisi',
            'kepala_lab',
            'kepala_sekolah',
            'wakasek_akademik'
        ) DEFAULT 'siswa'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert to previous enum (without new laboratory roles)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM(
            'admin',
            'guru',
            'siswa',
            'super_admin',
            'admin_ppdb',
            'admin_sa',
            'admin_perpus',
            'admin_lab',
            'admin_magang',
            'wakil_perusahaan'
        ) DEFAULT 'siswa'");
    }
}
