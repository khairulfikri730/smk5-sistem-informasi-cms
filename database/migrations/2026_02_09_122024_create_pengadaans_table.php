<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengadaansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('pengadaans')) {
            Schema::create('pengadaans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_barang');
                $table->text('spesifikasi');
                $table->integer('jumlah');
                $table->decimal('estimasi_harga_satuan', 15, 2);
                $table->decimal('estimasi_total_harga', 15, 2);
                $table->text('alasan_pengadaan');
                
                // Requester (e.g. Kepala Lab)
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                
                // Status: pending, approved, rejected, completed
                $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
                
                // Approval details
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamp('approved_at')->nullable();
                $table->text('approval_notes')->nullable(); // For rejection reason or approval notes

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengadaans');
    }
}
