<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;
      protected $fillable = [
        'skill_title_id',
        'name',
        'level',
        'icon',
        'icon_url'
      ];
      public function title()
{
    return $this->belongsTo(SkillTitle::class, 'skill_title_id');
}
}
