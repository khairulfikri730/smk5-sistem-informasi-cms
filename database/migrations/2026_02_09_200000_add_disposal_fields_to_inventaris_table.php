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
        Schema::table('inventaris', function (Blueprint $table) {
            if (!Schema::hasColumn('inventaris', 'disposal_status')) {
                $table->string('disposal_status')->nullable()->after('status');
            }
            if (!Schema::hasColumn('inventaris', 'disposal_recommended_at')) {
                $table->timestamp('disposal_recommended_at')->nullable();
            }
            if (!Schema::hasColumn('inventaris', 'disposal_recommended_by')) {
                $table->unsignedBigInteger('disposal_recommended_by')->nullable();
            }
            if (!Schema::hasColumn('inventaris', 'disposal_reason')) {
                $table->text('disposal_reason')->nullable();
            }
            if (!Schema::hasColumn('inventaris', 'disposal_approved_at')) {
                $table->timestamp('disposal_approved_at')->nullable();
            }
            if (!Schema::hasColumn('inventaris', 'disposal_approved_by')) {
                $table->unsignedBigInteger('disposal_approved_by')->nullable();
            }
            if (!Schema::hasColumn('inventaris', 'disposal_approval_notes')) {
                $table->text('disposal_approval_notes')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $columns = [
                'disposal_status',
                'disposal_recommended_at',
                'disposal_recommended_by',
                'disposal_reason',
                'disposal_approved_at',
                'disposal_approved_by',
                'disposal_approval_notes'
            ];
            
            $toDrop = [];
            foreach ($columns as $col) {
                if (Schema::hasColumn('inventaris', $col)) {
                    $toDrop[] = $col;
                }
            }
            
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });
    }
};
