<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectContactInfo extends Model
{
    protected $fillable = [
        'telephone',
        'whatsapp',
        'mobile_numbers',
    ];

    protected $casts = [
        'mobile_numbers' => 'array',
    ];
}
