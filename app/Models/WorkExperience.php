<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    use HasFactory;
     protected $fillable = [
        'employer_id',
        'position_title',
        'description',
        'start_date',
        'end_date',
        'is_present',
    ];
    public function employer()
{
    return $this->belongsTo(Employer::class);
}
}
