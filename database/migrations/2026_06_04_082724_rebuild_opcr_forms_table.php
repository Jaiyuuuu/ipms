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
        Schema::dropIfExists('opcr_forms'); // Drop the old incomplete table

        Schema::create('opcr_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('office_name'); 
            $table->string('period');
            $table->string('status');
            $table->decimal('final_rating', 5, 2)->nullable();
            
            // Reviewer Tracking
            $table->unsignedBigInteger('reviewer_id')->nullable();
            $table->text('reviewer_remarks')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            
            // Dynamic Columns for 3 Core Functions and 2 Support Functions (Matching PDF format)
            for ($i = 1; $i <= 5; $i++) {
                $type = $i <= 3 ? 'core' : 'supp';
                $num = $i <= 3 ? $i : $i - 3; // core_1, core_2, core_3, supp_1, supp_2
                
                $table->text("{$type}_{$num}_mfo")->nullable();
                $table->text("{$type}_{$num}_indicator")->nullable();
                $table->string("{$type}_{$num}_budget")->nullable();
                $table->string("{$type}_{$num}_accountable")->nullable();
                $table->text("{$type}_{$num}_actual")->nullable();
                $table->string("{$type}_{$num}_evidence")->nullable();
                
                // Ratings by Reviewer
                $table->integer("{$type}_{$num}_q")->nullable();
                $table->integer("{$type}_{$num}_e")->nullable();
                $table->integer("{$type}_{$num}_t")->nullable();
                $table->decimal("{$type}_{$num}_a", 5, 2)->nullable(); // Average for the row
            }
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('opcr_forms', function (Blueprint $table) {
            //
        });
    }
};
