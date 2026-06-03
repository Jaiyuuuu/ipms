<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ipcr_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('period')->nullable();
            $table->string('faculty_name');
            $table->string('faculty_email');
            $table->string('faculty_position')->nullable();
            $table->string('faculty_department')->nullable();
            $table->text('objective_summary')->nullable();
            $table->unsignedTinyInteger('core_1_rating')->default(1);
            $table->unsignedTinyInteger('core_2_rating')->default(1);
            $table->unsignedTinyInteger('core_3_rating')->default(1);
            $table->unsignedTinyInteger('support_1_rating')->default(1);
            $table->unsignedTinyInteger('support_2_rating')->default(1);
            $table->decimal('core_average', 5, 2)->default(0);
            $table->decimal('support_average', 5, 2)->default(0);
            $table->decimal('row_average', 5, 2)->default(0);
            $table->decimal('weighted_score', 5, 2)->default(0);
            $table->decimal('final_rating', 5, 2)->default(0);
            $table->text('faculty_comments')->nullable();
            $table->string('status')->default('Draft');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('program_head_reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('program_head_remarks')->nullable();
            $table->timestamp('program_head_reviewed_at')->nullable();
            $table->foreignId('dean_reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('dean_remarks')->nullable();
            $table->timestamp('dean_reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ipcr_forms');
    }
};
