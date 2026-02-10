<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Removes kondisi column from bahan table since materials (bahan) are consumables
     * and don't have a damage/condition status. Also adds stok_minimal for low stock alerts.
     */
    public function up(): void
    {
        if (!Schema::hasTable('bahan')) {
            return; // Table doesn't exist, skip
        }

        Schema::table('bahan', function (Blueprint $table) {
            // Add stok_minimal column if it doesn't exist
            if (!Schema::hasColumn('bahan', 'stok_minimal')) {
                $table->integer('stok_minimal')->default(5)->after('satuan');
            }
        });

        // Drop the kondisi column if it exists - materials don't need condition status
        if (Schema::hasColumn('bahan', 'kondisi')) {
            Schema::table('bahan', function (Blueprint $table) {
                $table->dropColumn('kondisi');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('bahan')) {
            return;
        }

        // Re-add kondisi column if it doesn't exist
        if (!Schema::hasColumn('bahan', 'kondisi')) {
            Schema::table('bahan', function (Blueprint $table) {
                $table->string('kondisi')->default('baik')->after('satuan');
            });
        }

        // Remove stok_minimal column if it exists
        if (Schema::hasColumn('bahan', 'stok_minimal')) {
            Schema::table('bahan', function (Blueprint $table) {
                $table->dropColumn('stok_minimal');
            });
        }
    }
};
