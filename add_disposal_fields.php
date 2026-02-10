<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasColumn('inventaris', 'disposal_status')) {
    Schema::table('inventaris', function (Blueprint $table) {
        $table->string('disposal_status')->nullable()->after('status');
        $table->timestamp('disposal_recommended_at')->nullable();
        $table->unsignedBigInteger('disposal_recommended_by')->nullable();
        $table->text('disposal_reason')->nullable();
        $table->timestamp('disposal_approved_at')->nullable();
        $table->unsignedBigInteger('disposal_approved_by')->nullable();
        $table->text('disposal_approval_notes')->nullable();
    });
    echo "Successfully added disposal fields to inventaris table.\n";
} else {
    echo "Disposal fields already exist.\n";
}
?>
