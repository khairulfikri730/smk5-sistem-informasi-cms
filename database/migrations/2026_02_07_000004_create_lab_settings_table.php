<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('lab_settings')) {
            Schema::create('lab_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->string('description')->nullable();
                $table->timestamps();
            });
    
            // Insert default settings
            DB::table('lab_settings')->insert([
                [
                    'key' => 'allow_take_home',
                    'value' => 'false',
                    'description' => 'Izinkan alat dibawa pulang oleh siswa/guru',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'key' => 'max_items_per_borrow',
                    'value' => '5',
                    'description' => 'Maksimal jumlah item per peminjaman',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'key' => 'max_borrow_days',
                    'value' => '7',
                    'description' => 'Maksimal hari peminjaman',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'key' => 'require_approval',
                    'value' => 'true',
                    'description' => 'Peminjaman memerlukan persetujuan admin',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('lab_settings');
    }
};
