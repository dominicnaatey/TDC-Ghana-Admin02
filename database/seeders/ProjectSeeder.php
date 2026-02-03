<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'name' => 'Community 26 Housing Project',
                'slug' => 'community-26-housing-project',
                'description' => 'A modern residential community project featuring 500+ housing units with state-of-the-art infrastructure including paved roads, water, and electricity supply.',
                'status' => 'ongoing',
                'project_type' => 'Residential',
                'category' => 'Housing',
                'is_featured' => true,
                'location' => 'Community 26, Tema',
                'landmark' => 'Near Kpone Barrier',
                'budget' => 5000000.00,
                'beneficiaries' => 2000,
                'cover_image_path' => null, // Will use placeholder
                'start_date' => Carbon::now()->subMonths(6),
                'end_date' => Carbon::now()->addMonths(18),
                'is_published' => true,
                'published_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'facilities' => json_encode(['Schools', 'Hospital', 'Police Station', 'Shopping Center']),
                'features' => json_encode(['Gated Community', '24/7 Security', 'Tarred Roads']),
            ],
            [
                'name' => 'Kaiser Flats Renovation',
                'slug' => 'kaiser-flats-renovation',
                'description' => 'Comprehensive renovation of the historic Kaiser Flats to provide modern and safe housing for residents.',
                'status' => 'completed',
                'project_type' => 'Renovation',
                'category' => 'Housing',
                'is_featured' => false,
                'location' => 'Community 4, Tema',
                'landmark' => 'Kaiser Roundabout',
                'budget' => 1200000.00,
                'beneficiaries' => 500,
                'cover_image_path' => null,
                'start_date' => Carbon::now()->subMonths(24),
                'end_date' => Carbon::now()->subMonths(2),
                'is_published' => true,
                'published_at' => Carbon::now()->subMonths(2),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'facilities' => json_encode(['Parking', 'Community Center']),
                'features' => json_encode(['New Roofing', 'Painting', 'Plumbing Upgrade']),
            ],
             [
                'name' => 'Site 3 Development',
                'slug' => 'site-3-development',
                'description' => 'Upcoming mixed-use development project.',
                'status' => 'planning',
                'project_type' => 'Mixed-Use',
                'category' => 'Development',
                'is_featured' => false,
                'location' => 'Community 1, Tema',
                'landmark' => 'Main Harbour Road',
                'budget' => 8000000.00,
                'beneficiaries' => 0,
                'cover_image_path' => null,
                'start_date' => Carbon::now()->addMonths(3),
                'end_date' => Carbon::now()->addMonths(36),
                'is_published' => true,
                'published_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'facilities' => json_encode([]),
                'features' => json_encode([]),
            ]
        ]);
    }
}
