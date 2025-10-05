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
        Schema::create('education', function (Blueprint $table) {
            $table->id();
             $table->string('institution');      // e.g., "University of Colombo"
            $table->string('course_title');     // e.g., "Software Engineering"
            $table->string('degree_type');      // e.g., "BSc", "Diploma", "Masters"
            $table->string('duration')->nullable(); // e.g., "2018 - 2022"
            $table->string('pass_category')->nullable(); // e.g., "First Class", "Distinction"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
