<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

file_put_contents('output_schema_verify.txt', json_encode(Schema::getColumnListing('inventaris'), JSON_PRETTY_PRINT));
?>
