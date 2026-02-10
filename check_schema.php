<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

file_put_contents('output_data.txt', json_encode(DB::table('inventaris')->select('kondisi_new')->limit(5)->get(), JSON_PRETTY_PRINT));
?>
