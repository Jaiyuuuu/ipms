public function up()
{
    Schema::table('ipcr_forms', function (Blueprint $table) {
        for ($i = 1; $i <= 5; $i++) $table->string("core_{$i}_evidence")->nullable();
        for ($i = 1; $i <= 6; $i++) $table->string("support_{$i}_evidence")->nullable();
    });
}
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
            //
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
