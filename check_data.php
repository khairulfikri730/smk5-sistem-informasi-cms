<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Labor;
use App\Models\Inventaris;

$labors = Labor::all();
$inventaris = Inventaris::all();

echo "LABORS:\n";
foreach ($labors as $l) {
    echo "ID: {$l->id} | Name: {$l->nama_labor} | Code: {$l->kode}\n";
}

echo "\nINVENTARIS:\n";
foreach ($inventaris as $i) {
    echo "ID: {$i->id} | Nama: {$i->nama_inventaris} | Lokasi: {$i->lokasi} | Labor ID: {$i->labor_id}\n";
}
