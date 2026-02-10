<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Migration Check Script ===\n\n";

// Check if tables exist
echo "1. Checking table existence:\n";
echo "   - inventaris: " . (Schema::hasTable('inventaris') ? 'EXISTS' : 'NOT EXISTS') . "\n";
echo "   - pengadaans: " . (Schema::hasTable('pengadaans') ? 'EXISTS' : 'NOT EXISTS') . "\n\n";

// Check current column structure
if (Schema::hasTable('pengadaans')) {
    echo "2. Pengadaans columns:\n";
    $columns = Schema::getColumnListing('pengadaans');
    foreach ($columns as $col) {
        $type = Schema::getColumnType('pengadaans', $col);
        echo "   - $col ($type)\n";
    }
    echo "\n";
}

echo "=== Done ===\n";
