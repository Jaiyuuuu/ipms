<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('ipcr_forms', function (Blueprint $table) {
        $table->unsignedBigInteger('vp_reviewer_id')->nullable();
        $table->unsignedBigInteger('president_reviewer_id')->nullable();
        $table->text('vp_remarks')->nullable();
        $table->text('president_remarks')->nullable();
        $table->timestamp('vp_reviewed_at')->nullable();
        $table->timestamp('president_reviewed_at')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            //
        });
    }
};
