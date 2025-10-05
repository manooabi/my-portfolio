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
        Schema::table('skills', function (Blueprint $table) {
            //
         $table->foreignId('skill_title_id')->nullable()->after('id')->constrained('skill_titles')->onDelete('cascade');

        });
         // Optional: migrate existing names to skill_titles
    $skills = \App\Models\Skill::all();
    foreach ($skills as $skill) {
        $title = \App\Models\SkillTitle::firstOrCreate(['name' => $skill->name]);
        $skill->skill_title_id = $title->id;
        $skill->save();
    }

    Schema::table('skills', function (Blueprint $table) {
        $table->dropColumn('title');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            //
        $table->string('title')->after('id');
        $table->dropForeign(['skill_title_id']);
        $table->dropColumn('skill_title_id');
        });
    }
};
