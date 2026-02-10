<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiswaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('id')->on('users')->onDelete('cascade');
            $table->foreignId('kelas_id')->nullable();
            $table->string('nisn')->unique();
            $table->string('kelas');
            $table->string('jurusan');
            $table->string('jenis_kelamin')->default('Laki-laki');
            $table->date('tanggal_lahir')->default(now());
            $table->text('alamat')->default('Belum diisi');
            $table->string('no_hp')->default('Belum diisi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Kembalikan ke nullable jika diperlukan
            $table->string('kelas')->nullable()->change();
            $table->string('jurusan')->nullable()->change();
            $table->string('jenis_kelamin')->nullable()->change();
            $table->date('tanggal_lahir')->nullable()->change();
            $table->text('alamat')->nullable()->change();
            $table->string('no_hp')->nullable()->change();
        });
    }
}