<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            // Admin approval workflow
            $table->enum('admin_status', ['pending_review', 'approved_by_admin', 'rejected_by_admin'])
                ->default('pending_review')
                ->after('status');
            $table->foreignId('reviewed_by')->nullable()->after('admin_status')
                ->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('admin_notes')->nullable()->after('reviewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropColumn(['admin_status', 'reviewed_by', 'reviewed_at', 'admin_notes']);
        });
    }
};
