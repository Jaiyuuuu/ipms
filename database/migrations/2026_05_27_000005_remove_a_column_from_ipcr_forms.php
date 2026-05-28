<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            // Drop the "A" (Acceptability) columns from core functions
            foreach (range(1, 5) as $idx) {
                if (Schema::hasColumn('ipcr_forms', "core_{$idx}_a")) {
                    $table->dropColumn("core_{$idx}_a");
                }
            }

            // Drop the "A" (Acceptability) columns from support functions
            foreach (range(1, 6) as $idx) {
                if (Schema::hasColumn('ipcr_forms', "support_{$idx}_a")) {
                    $table->dropColumn("support_{$idx}_a");
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            // Restore the "A" columns for core functions
            foreach (range(1, 5) as $idx) {
                $table->unsignedTinyInteger("core_{$idx}_a")->nullable();
            }

            // Restore the "A" columns for support functions
            foreach (range(1, 6) as $idx) {
                $table->unsignedTinyInteger("support_{$idx}_a")->nullable();
            }
        });
    }
};
