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
        Schema::create('pinjam_eksternal', function (Blueprint $table) {
            $table->id();
            
            // Item being borrowed
            $table->foreignId('inventaris_id')->constrained('inventaris')->onDelete('cascade');
            $table->foreignId('laboratorium_id')->nullable()->constrained('labor')->onDelete('set null');
            $table->integer('jumlah')->default(1);
            
            // External borrower identity
            $table->string('nama_peminjam');
            $table->string('instansi')->nullable();
            $table->string('no_hp');
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_identitas'); // KTP/SIM number
            $table->string('foto_identitas')->nullable(); // Path to ID photo
            
            // Borrowing details
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->text('tujuan');
            
            // Approval workflow
            $table->enum('status', [
                'menunggu_kepala_lab',
                'menunggu_kepala_sekolah', 
                'disetujui',
                'ditolak',
                'dipinjam',
                'dikembalikan'
            ])->default('menunggu_kepala_lab');
            
            $table->foreignId('approved_by_kepala_lab')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_kepala_lab')->nullable();
            $table->foreignId('approved_by_kepala_sekolah')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at_kepala_sekolah')->nullable();
            $table->text('alasan_penolakan')->nullable();
            
            // Return tracking
            $table->date('tanggal_kembali_aktual')->nullable();
            $table->enum('kondisi_kembali', ['baik', 'rusak_ringan', 'rusak_sedang', 'rusak_berat', 'hilang'])->nullable();
            $table->text('catatan_kerusakan')->nullable();
            $table->decimal('nilai_ganti_rugi', 12, 2)->nullable();
            $table->boolean('ganti_rugi_lunas')->default(false);
            
            // Admin who created the record
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjam_eksternal');
    }
};
