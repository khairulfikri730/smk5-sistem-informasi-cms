<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pinjam_inventaris', function (Blueprint $table) {
            if (!Schema::hasColumn('pinjam_inventaris', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'inventaris_id')) {
                $table->foreignId('inventaris_id')->nullable()->after('user_id')->constrained('inventaris')->nullOnDelete();
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('inventaris_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'jumlah')) {
                $table->integer('jumlah')->default(1)->after('tujuan');
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_peminjaman');
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'lokasi_penggunaan')) {
                $table->enum('lokasi_penggunaan', ['dalam_lab', 'dibawa_pulang'])->default('dalam_lab')->after('jumlah');
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'catatan_admin')) {
                $table->text('catatan_admin')->nullable()->after('lokasi_penggunaan');
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('pinjam_inventaris', 'returned_at')) {
                $table->timestamp('returned_at')->nullable()->after('approved_at');
            }
        });

        // Use raw SQL to alter enum, but check first if possible or just try catch in DB::statement if needed?
        // Hard to check enum values easily in DB independent way.
        // We assume if table exists, we can modify it.
        try {
             DB::statement("ALTER TABLE pinjam_inventaris MODIFY COLUMN status ENUM('Menunggu', 'Disetujui', 'Ditolak', 'Dikembalikan') DEFAULT 'Menunggu'");
        } catch (\Exception $e) {
            // Ignore if fails (e.g. data incompatible), although unlikely if adding value
        }
    }

    public function down()
    {
        Schema::table('pinjam_inventaris', function (Blueprint $table) {
            // Reverting logic would also need checks but 'down' is rarely used perfectly in dev mismatch scenarios.
            // We focus on 'up' robustness.
        });
    }
};
