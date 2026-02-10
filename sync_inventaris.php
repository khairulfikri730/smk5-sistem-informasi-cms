<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Labor;
use App\Models\Inventaris;

$labs = Labor::all();
$items = Inventaris::whereNull('labor_id')->get();

echo "Syncing " . count($items) . " items...\n";

foreach ($items as $item) {
    // Attempt to match by name
    $match = $labs->first(function($lab) use ($item) {
        // Simple match
        if (trim($lab->nama_labor) == trim($item->lokasi)) return true;
        // Match if lokasi contains lab name or vice versa
        if (strpos($item->lokasi, $lab->nama_labor) !== false) return true;
        if (strpos($lab->nama_labor, $item->lokasi) !== false) return true;
        // Match by code if lokasi contains code
        if ($lab->kode && strpos($item->lokasi, $lab->kode) !== false) return true;
        
        return false;
    });

    if ($match) {
        $item->labor_id = $match->id;
        $item->save();
        echo "Matched: [{$item->nama_inventaris}] -> [{$match->nama_labor}]\n";
    } else {
        echo "No match for: [{$item->nama_inventaris}] at [{$item->lokasi}]\n";
    }
}

echo "Done.\n";
