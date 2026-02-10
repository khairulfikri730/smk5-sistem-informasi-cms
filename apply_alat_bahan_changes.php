<?php
/**
 * Direct migration script to update database schema for Alat/Bahan differentiation.
 * Run with: php apply_alat_bahan_changes.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Applying Alat/Bahan Differentiation Changes ===\n\n";

try {
    // 1. Update inventaris kondisi values to new format
    echo "1. Updating inventaris kondisi values...\n";
    if (Schema::hasTable('inventaris')) {
        $updated = DB::table('inventaris')
            ->where('kondisi', 'Baik')
            ->update(['kondisi' => 'baik']);
        echo "   Updated $updated rows with 'Baik' -> 'baik'\n";
        
        $updated = DB::table('inventaris')
            ->where('kondisi', 'Rusak Ringan')
            ->update(['kondisi' => 'rusak_ringan']);
        echo "   Updated $updated rows with 'Rusak Ringan' -> 'rusak_ringan'\n";
        
        $updated = DB::table('inventaris')
            ->where('kondisi', 'Rusak Berat')
            ->update(['kondisi' => 'rusak_berat']);
        echo "   Updated $updated rows with 'Rusak Berat' -> 'rusak_berat'\n";
        
        echo "   Inventaris kondisi update complete!\n\n";
    } else {
        echo "   Inventaris table not found, skipping...\n\n";
    }

    // 2. Update bahan table - add stok_minimal, remove kondisi
    echo "2. Updating bahan table...\n";
    if (Schema::hasTable('bahan')) {
        // Add stok_minimal column if not exists
        if (!Schema::hasColumn('bahan', 'stok_minimal')) {
            Schema::table('bahan', function ($table) {
                $table->integer('stok_minimal')->default(5)->after('satuan');
            });
            echo "   Added stok_minimal column\n";
        } else {
            echo "   stok_minimal column already exists\n";
        }
        
        // Remove kondisi column if exists
        if (Schema::hasColumn('bahan', 'kondisi')) {
            Schema::table('bahan', function ($table) {
                $table->dropColumn('kondisi');
            });
            echo "   Removed kondisi column\n";
        } else {
            echo "   kondisi column already removed\n";
        }
        
        echo "   Bahan table update complete!\n\n";
    } else {
        echo "   Bahan table not found, skipping...\n\n";
    }

    echo "=== All changes applied successfully! ===\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
}
