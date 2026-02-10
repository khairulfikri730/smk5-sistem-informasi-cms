<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Inventaris;

$items = Inventaris::all();
echo "Total items: " . count($items) . "\n";
foreach ($items as $i) {
    echo "ID: {$i->id} | Name: {$i->nama_inventaris} | Condition: {$i->kondisi} | Lab: " . ($i->labor->nama_labor ?? 'None') . " | Status: {$i->status}\n";
}
