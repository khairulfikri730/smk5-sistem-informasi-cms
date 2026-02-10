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
        if (!Schema::hasTable('bahan')) {
            Schema::create('bahan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('labor_id')->constrained('labor')->onDelete('cascade');
                $table->string('nama_bahan');
                $table->integer('jumlah')->default(0);
                $table->string('satuan')->default('unit'); // unit, kg, liter, buah, dll
                $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat', 'habis'])->default('baik');
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan');
    }
};
