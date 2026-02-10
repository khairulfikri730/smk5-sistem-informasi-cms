<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$labs = App\Models\Labor::all();
foreach ($labs as $l) {
    file_put_contents('labs_output.txt', "ID: {$l->id} | Name: {$l->nama_labor}\n", FILE_APPEND);
}
