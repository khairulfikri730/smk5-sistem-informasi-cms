<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Altering table pinjam_labor...\n";
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE pinjam_labor MODIFY waktu VARCHAR(50) NOT NULL");
    echo "Success! Table altered.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
