<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            // Add head remarks for core functions
            foreach (range(1, 5) as $idx) {
                $table->text("core_{$idx}_head_remark")->nullable();
            }

            // Add head remarks for support functions
            foreach (range(1, 6) as $idx) {
                $table->text("support_{$idx}_head_remark")->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            // Drop head remarks for core functions
            foreach (range(1, 5) as $idx) {
                $table->dropColumn("core_{$idx}_head_remark");
            }

            // Drop head remarks for support functions
            foreach (range(1, 6) as $idx) {
                $table->dropColumn("support_{$idx}_head_remark");
            }
        });
    }
};
