<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Labor;
use App\Models\Inventaris;

$labs = Labor::all();
$item = Inventaris::find(8);

// Item 8 is "Toolset Otomotif (Teknik Bisnis Sepeda Motor)"
// This should match lab ID 11: "Laboratorium Teknik Otomotif -Teknik Bisnis Sepeda Motor"

if ($item && !$item->labor_id) {
    echo "Item: {$item->nama_inventaris}\n";
    echo "Lokasi: {$item->lokasi}\n";
    
    // Try to match
    $match = $labs->first(function($lab) use ($item) {
        if (strpos($item->lokasi, 'Teknik Bisnis Sepeda Motor') !== false) {
            if (strpos($lab->nama_labor, 'Teknik Bisnis Sepeda Motor') !== false) {
                return true;
            }
        }
        return false;
    });
    
    if ($match) {
        $item->labor_id = $match->id;
        $item->save();
        echo "Matched to: {$match->nama_labor} (ID: {$match->id})\n";
    } else {
        echo "No match found\n";
    }
}

echo "\nAll items:\n";
foreach (Inventaris::all() as $i) {
    echo "ID: {$i->id} | {$i->nama_inventaris} | Lab ID: {$i->labor_id} | Lokasi: {$i->lokasi}\n";
}
