<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('action', 50); 
                $table->string('model_type', 100); 
                $table->unsignedBigInteger('model_id');
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->text('description')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
    
                $table->index(['model_type', 'model_id']);
                $table->index('action');
                $table->index('created_at');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
    }
};
