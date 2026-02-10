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
        if (!Schema::hasColumn('labor', 'jenis')) {
            Schema::table('labor', function (Blueprint $table) {
                $table->enum('jenis', [
                    'komputer',
                    'kimia', 
                    'fisika',
                    'biologi',
                    'multimedia',
                    'bahasa',
                    'lainnya'
                ])->default('komputer')->after('kode');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('labor', 'jenis')) {
            Schema::table('labor', function (Blueprint $table) {
                $table->dropColumn('jenis');
            });
        }
    }
};
