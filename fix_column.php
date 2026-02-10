<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Try modern syntax first (MySQL 8.0+, MariaDB 10.5+)
    DB::statement("ALTER TABLE inventaris RENAME COLUMN kondisi_new TO kondisi");
    echo "Success: Renamed column 'kondisi_new' to 'kondisi' using RENAME COLUMN.\n";
} catch (\Exception $e) {
    echo "RENAME COLUMN failed: " . $e->getMessage() . "\nAttempting fallback...\n";
    try {
        // Fallback for older MySQL versions
        // Warning: This assumes VARCHAR(255). If it was ENUM, it might change type.
        // But since data is strings 'baik', 'rusak_ringan', VARCHAR is safe container.
        DB::statement("ALTER TABLE inventaris CHANGE kondisi_new kondisi VARCHAR(255) NULL");
        echo "Success: Renamed column 'kondisi_new' to 'kondisi' using CHANGE.\n";
    } catch (\Exception $e2) {
        echo "CHANGE failed: " . $e2->getMessage() . "\n";
    }
}
?>
