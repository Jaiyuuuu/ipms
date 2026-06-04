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
            $table->unsignedBigInteger('supervisor_reviewer_id')->nullable();
            $table->text('supervisor_remarks')->nullable();
            $table->timestamp('supervisor_reviewed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            $table->dropColumn(['supervisor_reviewer_id', 'supervisor_remarks', 'supervisor_reviewed_at']);
        });
    }
};
