<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagementMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'qualifications',
        'image_path',
        'bio',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'qualifications' => 'array',
        'is_active' => 'boolean',
    ];
}
