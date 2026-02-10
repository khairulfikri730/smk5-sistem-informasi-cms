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
        Schema::table('inventaris', function (Blueprint $table) {
            $table->string('tindak_lanjut')->nullable()->after('disposal_status');
            $table->text('catatan_kepala_lab')->nullable()->after('tindak_lanjut');
            $table->timestamp('tindak_lanjut_at')->nullable()->after('catatan_kepala_lab');
            $table->unsignedBigInteger('tindak_lanjut_by')->nullable()->after('tindak_lanjut_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->dropColumn(['tindak_lanjut', 'catatan_kepala_lab', 'tindak_lanjut_at', 'tindak_lanjut_by']);
        });
    }
};
