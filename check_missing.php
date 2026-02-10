<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Inventaris;

$items = Inventaris::whereNull('labor_id')->get();
echo "Items with missing labor_id: " . count($items) . "\n";
foreach ($items as $i) {
    echo "ID: {$i->id} | Name: {$i->nama_inventaris} | Lokasi: {$i->lokasi}\n";
}
