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
        Schema::table('education', function (Blueprint $table) {
            //
             $table->date('start_date')->nullable()->after('degree_type');
            $table->date('end_date')->nullable()->after('start_date');

                // Remove duration column if it exists
            if (Schema::hasColumn('education', 'duration')) {
                $table->dropColumn('duration');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('education', function (Blueprint $table) {
            //
             $table->string('duration')->nullable()->after('degree_type');
            $table->dropColumn(['start_date', 'end_date']);
        });
    }
};
