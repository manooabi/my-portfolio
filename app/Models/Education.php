<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
      protected $fillable = [
        'institution_id',
        'course_title',
        'degree_type',
        'duration',
        'start_date',
        'end_date',
        'pass_category',
    ];
    public function institution()
{
    return $this->belongsTo(\App\Models\Institution::class);
}

}
