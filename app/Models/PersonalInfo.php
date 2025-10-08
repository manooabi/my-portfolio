<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalInfo extends Model
{
    use HasFactory;
        protected $fillable = [
        'name',
        'designation',
        'bio',
        'email',
        'phone',
        'address',
        'profile_image',
        'profile_image_url',
        'cv',
        'cv_url',
        'social_links',
    ];
        // Helper to get social links as array
    public function getSocialLinksAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setSocialLinksAttribute($value)
    {
        $this->attributes['social_links'] = json_encode($value);
    }
}
