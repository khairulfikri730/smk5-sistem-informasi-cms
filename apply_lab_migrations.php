<?php
/**
 * Script to apply laboratory module migrations directly
 * Run with: php apply_lab_migrations.php
 */

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    echo "Starting laboratory migrations...\n";

    // 1. Add jenis column to labor table
    if (!Schema::hasColumn('labor', 'jenis')) {
        DB::statement("ALTER TABLE labor ADD COLUMN jenis ENUM('komputer','kimia','fisika','biologi','multimedia','bahasa','lainnya') DEFAULT 'komputer' AFTER kode");
        echo "✓ Added 'jenis' column to labor table\n";
    } else {
        echo "- 'jenis' column already exists in labor table, skipping\n";
    }

    // 2. Create bahan table
    if (!Schema::hasTable('bahan')) {
        DB::statement("
            CREATE TABLE bahan (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                labor_id BIGINT UNSIGNED NOT NULL,
                nama_bahan VARCHAR(255) NOT NULL,
                jumlah INT DEFAULT 0,
                satuan VARCHAR(50) DEFAULT 'unit',
                kondisi ENUM('baik','rusak_ringan','rusak_berat','habis') DEFAULT 'baik',
                keterangan TEXT NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                FOREIGN KEY (labor_id) REFERENCES labor(id) ON DELETE CASCADE
            )
        ");
        echo "✓ Created 'bahan' table\n";
    } else {
        echo "- 'bahan' table already exists, skipping\n";
    }

    echo "\nAll migrations completed successfully!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
