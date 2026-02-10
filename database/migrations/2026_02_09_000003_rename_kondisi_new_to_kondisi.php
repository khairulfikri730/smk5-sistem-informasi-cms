<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class RenameKondisiNewToKondisi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('inventaris', 'kondisi_new') && !Schema::hasColumn('inventaris', 'kondisi')) {
            // Rename kondisi_new to kondisi
            // Using DB statement to avoid doctrine/dbal dependency
            DB::statement("ALTER TABLE inventaris CHANGE kondisi_new kondisi VARCHAR(255) NULL");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('inventaris', 'kondisi') && !Schema::hasColumn('inventaris', 'kondisi_new')) {
            DB::statement("ALTER TABLE inventaris CHANGE kondisi kondisi_new VARCHAR(255) NULL");
        }
    }
}
