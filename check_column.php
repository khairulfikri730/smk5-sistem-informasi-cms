<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $columns = \Illuminate\Support\Facades\DB::select("DESCRIBE pinjam_labor");
    foreach ($columns as $col) {
        if ($col->Field == 'waktu') {
            echo "Column 'waktu' type: " . $col->Type . "\n";
        }
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
