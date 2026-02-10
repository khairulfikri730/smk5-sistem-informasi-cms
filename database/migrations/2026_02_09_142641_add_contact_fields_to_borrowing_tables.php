<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContactFieldsToBorrowingTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pinjam_labor', function (Blueprint $table) {
            $table->string('email')->nullable()->after('nama');
            $table->string('no_hp')->nullable()->after('email');
        });

        Schema::table('pinjam_inventaris', function (Blueprint $table) {
            $table->string('email')->nullable()->after('nama');
            $table->string('no_hp')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pinjam_labor', function (Blueprint $table) {
            $table->dropColumn(['email', 'no_hp']);
        });

        Schema::table('pinjam_inventaris', function (Blueprint $table) {
            $table->dropColumn(['email', 'no_hp']);
        });
    }
}
