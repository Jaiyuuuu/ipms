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
        Schema::table('ipcr_forms', function (Blueprint $table) {
            $table->unsignedBigInteger('director_reviewer_id')->nullable();
            $table->text('director_remarks')->nullable();
            $table->timestamp('director_reviewed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            $table->dropColumn(['director_reviewer_id', 'director_remarks', 'director_reviewed_at']);
        });
    }
};
