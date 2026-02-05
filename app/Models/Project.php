<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'cover_image_path', 'start_date', 'end_date', 'is_published', 'published_at',
        'status', 'project_type', 'category', 'is_featured', 'location', 'landmark',
        'budget', 'beneficiaries', 'image_gallery', 'facilities', 'features', 'key_features',
        'highlights', 'apartment_types', 'payment_details', 'phasing', 'announcements',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'image_gallery' => 'array',
        'facilities' => 'array',
        'features' => 'array',
        'key_features' => 'array',
        'apartment_types' => 'array',
        'payment_details' => 'array',
        'phasing' => 'array',
        'announcements' => 'array',
        'contact_info' => 'array',
    ];

    public function contactInfo()
    {
        return $this->hasOne(ContactInfo::class);
    }
}
