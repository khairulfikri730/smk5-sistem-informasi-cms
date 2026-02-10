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
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            // User relationships
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('set null');
            $table->foreignId('inventaris_id')->nullable()->after('user_id')->constrained('inventaris')->onDelete('set null');
            
            // Damage severity level
            $table->enum('tingkat_kerusakan', ['ringan', 'sedang', 'berat'])->default('ringan')->after('deskripsi_kerusakan');
            
            // Photo evidence
            $table->string('foto')->nullable()->after('tingkat_kerusakan');
            
            // Condition tracking
            $table->string('kondisi_sebelum')->nullable()->after('foto');
            $table->string('kondisi_sesudah')->nullable()->after('kondisi_sebelum');
            
            // Handling info
            $table->foreignId('ditangani_oleh')->nullable()->after('tanggapan')->constrained('users')->onDelete('set null');
            $table->timestamp('tanggal_penanganan')->nullable()->after('ditangani_oleh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['inventaris_id']);
            $table->dropForeign(['ditangani_oleh']);
            
            $table->dropColumn([
                'user_id',
                'inventaris_id',
                'tingkat_kerusakan',
                'foto',
                'kondisi_sebelum',
                'kondisi_sesudah',
                'ditangani_oleh',
                'tanggal_penanganan'
            ]);
        });
    }
};
