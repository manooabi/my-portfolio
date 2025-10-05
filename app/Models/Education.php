<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
      protected $fillable = [
        'institution',
        'course_title',
        'degree_type',
        'duration',
        'pass_category',
    ];
}
