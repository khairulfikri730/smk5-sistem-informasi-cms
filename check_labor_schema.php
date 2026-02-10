<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

file_put_contents('labor_schema.txt', json_encode(Schema::getColumnListing('labor'), JSON_PRETTY_PRINT));
?>
