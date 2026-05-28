<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            $table->date('ratee_date')->nullable();
            $table->string('discussed_with')->nullable();
            $table->date('discussed_date')->nullable();
            $table->string('assessed_by')->nullable();
            $table->date('assessed_date')->nullable();
            $table->date('final_rating_date')->nullable();

            foreach (range(1, 5) as $idx) {
                $table->text("core_{$idx}_actual")->nullable();
                $table->unsignedTinyInteger("core_{$idx}_q")->nullable();
                $table->unsignedTinyInteger("core_{$idx}_e")->nullable();
                $table->unsignedTinyInteger("core_{$idx}_t")->nullable();
                $table->unsignedTinyInteger("core_{$idx}_a")->nullable();
                $table->decimal("core_{$idx}_avg", 5, 2)->default(0);
                $table->text("core_{$idx}_remark")->nullable();
            }

            foreach (range(1, 6) as $idx) {
                $table->text("support_{$idx}_actual")->nullable();
                $table->unsignedTinyInteger("support_{$idx}_q")->nullable();
                $table->unsignedTinyInteger("support_{$idx}_e")->nullable();
                $table->unsignedTinyInteger("support_{$idx}_t")->nullable();
                $table->unsignedTinyInteger("support_{$idx}_a")->nullable();
                $table->decimal("support_{$idx}_avg", 5, 2)->default(0);
                $table->text("support_{$idx}_remark")->nullable();
            }

            $table->decimal('core_weighted', 5, 2)->default(0);
            $table->decimal('support_weighted', 5, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('ipcr_forms', function (Blueprint $table) {
            $table->dropColumn([
                'ratee_date',
                'discussed_with',
                'discussed_date',
                'assessed_by',
                'assessed_date',
                'final_rating_date',
                'core_weighted',
                'support_weighted',
            ]);

            foreach (range(1, 5) as $idx) {
                $table->dropColumn(["core_{$idx}_actual", "core_{$idx}_q", "core_{$idx}_e", "core_{$idx}_t", "core_{$idx}_a", "core_{$idx}_avg", "core_{$idx}_remark"]);
            }

            foreach (range(1, 6) as $idx) {
                $table->dropColumn(["support_{$idx}_actual", "support_{$idx}_q", "support_{$idx}_e", "support_{$idx}_t", "support_{$idx}_a", "support_{$idx}_avg", "support_{$idx}_remark"]);
            }
        });
    }
};
