<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('opcr_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('office_name'); 
            $table->string('period');
            $table->string('status');
            $table->string('final_rating')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('dean_reviewed_at')->nullable();
            $table->timestamp('vp_reviewed_at')->nullable();
            
            // Authentic Philippine OPCR Columns (3 Rows for MVP)
            for ($i = 1; $i <= 3; $i++) {
                $table->text("mfo_{$i}")->nullable();
                $table->text("indicator_{$i}")->nullable();
                $table->string("budget_{$i}")->nullable();
                $table->string("accountable_{$i}")->nullable();
                $table->text("actual_{$i}")->nullable();
                $table->string("evidence_{$i}")->nullable();
                
                // Ratings will be filled by the VP later
                $table->integer("q_{$i}")->nullable();
                $table->integer("e_{$i}")->nullable();
                $table->integer("t_{$i}")->nullable();
            }
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('opcr_forms'); }
};