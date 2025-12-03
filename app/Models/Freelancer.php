<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Freelancer extends Model
{
    protected $fillable = [
        'user_id','service_type','years_of_experience','about_you',
        'profile_photo','id_card','professional_license'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
