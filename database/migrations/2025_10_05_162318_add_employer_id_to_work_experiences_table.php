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
        Schema::table('work_experiences', function (Blueprint $table) {
            //
            $table->foreignId('employer_id')->nullable()->after('id')->constrained('employers')->onDelete('cascade');
        });
           // Optional: copy existing employer names to employer table and update employer_id
    $works = \App\Models\WorkExperience::all();
    foreach ($works as $work) {
        $employer = \App\Models\Employer::firstOrCreate(['name' => $work->employer]);
        $work->employer_id = $employer->id;
        $work->save();
    }

    // Remove old employer string column
    Schema::table('work_experiences', function (Blueprint $table) {
        $table->dropColumn('employer');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_experiences', function (Blueprint $table) {
            //
            $table->string('employer')->after('id')->nullable();
        $table->dropForeign(['employer_id']);
        $table->dropColumn('employer_id');
        });
    }
};
