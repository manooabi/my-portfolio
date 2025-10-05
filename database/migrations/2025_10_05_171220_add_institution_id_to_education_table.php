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
        if (!Schema::hasColumn('education', 'institution_id')) {
            $table->foreignId('institution_id')->nullable()->after('id')->constrained('institutions')->onDelete('cascade');
        }
    });

    // Optional: migrate existing institution names
    $educations = \App\Models\Education::all();
    foreach ($educations as $edu) {
        $institution = \App\Models\Institution::firstOrCreate(['name' => $edu->institution_name]);
        $edu->institution_id = $institution->id;
        $edu->save();
    }

    Schema::table('education', function (Blueprint $table) {
        if (Schema::hasColumn('education', 'institution_name')) {
            $table->dropColumn('institution_name');
        }
    });
}

public function down(): void
{
    Schema::table('education', function (Blueprint $table) {
        if (!Schema::hasColumn('education', 'institution_name')) {
            $table->string('institution_name')->after('id');
        }
        if (Schema::hasColumn('education', 'institution_id')) {
            $table->dropForeign(['institution_id']);
            $table->dropColumn('institution_id');
        }
    });
}
};
