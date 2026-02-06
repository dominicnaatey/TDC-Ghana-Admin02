<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GalleryMigrationSeeder extends Seeder
{
    public function run()
    {
        $albums = [
            "md-quarterly-durbar" => [
                "title" => "The Managing Director Engages Staff at Quarterly Durbar",
                "images" => [
                    "/images/gallery/1/1.jpeg",
                    "/images/gallery/1/3.JPG",
                    "/images/gallery/1/4.JPG",
                    "/images/gallery/1/5.JPG",
                    "/images/gallery/1/6.JPG",
                    "/images/gallery/1/7.JPG",
                    "/images/gallery/1/8.JPG",
                    "/images/gallery/1/9.JPG",
                    "/images/gallery/1/10.JPG",
                    "/images/gallery/1/11.JPG",
                    "/images/gallery/1/12.JPG",
                    "/images/gallery/1/13.JPG",
                    "/images/gallery/1/14.JPG",
                    "/images/gallery/1/15.JPG",
                    "/images/gallery/1/16.JPG",
                    "/images/gallery/1/17.JPG",
                    "/images/gallery/1/18.JPG",
                    "/images/gallery/1/19.JPG",
                ],
            ],
            "md-courtesy-call-community-7-imam" => [
                "title" => "TDC MD Pays Courtesy Call on Tema Community 7 Imam",
                "images" => [
                    "/images/gallery/2/1.jpg",
                    "/images/gallery/2/2.jpg",
                    "/images/gallery/2/3.jpg",
                    "/images/gallery/2/4.jpg",
                    "/images/gallery/2/5.jpg",
                    "/images/gallery/2/6.jpg",
                    "/images/gallery/2/7.jpg",
                    "/images/gallery/2/8.jpg",
                ],
            ],
            "housing-project-in-ho" => [
                "title" => "TDC Ghana Ltd. To Begin Housing Project In HO",
                "images" => [
                    "/images/gallery/3/1.JPG",
                    "/images/gallery/3/2.JPG",
                    "/images/gallery/3/3.JPG",
                    "/images/gallery/3/4.JPG",
                    "/images/gallery/3/5.JPG",
                    "/images/gallery/3/6.JPG",
                    "/images/gallery/3/7.JPG",
                    "/images/gallery/3/8.JPG",
                    "/images/gallery/3/9.JPG",
                    "/images/gallery/3/10.JPG",
                    "/images/gallery/3/11.JPG",
                    "/images/gallery/3/12.JPG",
                    "/images/gallery/3/13.JPG",
                    "/images/gallery/3/14.JPG",
                    "/images/gallery/3/15.JPG",
                    "/images/gallery/3/16.JPG",
                    "/images/gallery/3/17.JPG",
                    "/images/gallery/3/18.JPG",
                ],
            ],
            "mwhwr-budget-guidance-2025" => [
                "title" => "Ministry of Works, Housing and Water Resources Guides TDC Ghana Ltd. on 2025 Budget Preparation",
                "images" => [
                    "/images/gallery/4/1.JPG",
                    "/images/gallery/4/2.JPG",
                    "/images/gallery/4/3.JPG",
                    "/images/gallery/4/4.JPG",
                    "/images/gallery/4/5.JPG",
                    "/images/gallery/4/6.JPG",
                    "/images/gallery/4/7.JPG",
                ],
            ],
            "tdc-commitment-ibiexpo-2025" => [
                "title" => "TDC Ghana Ltd. Showcases Commitment to  Development at International Building, Infrastructure & Investment Expo 2025",
                "images" => [
                    "/images/gallery/5/1.jpg",
                    "/images/gallery/5/2.jpg",
                    "/images/gallery/5/3.jpg",
                    "/images/gallery/5/4.jpg",
                    "/images/gallery/5/5.jpg",
                    "/images/gallery/5/6.jpg",
                    "/images/gallery/5/7.jpg",
                ],
            ],
        ];

        // Ensure destination directory exists
        $destinationDir = storage_path('app/public/gallery-albums');
        if (!File::exists($destinationDir)) {
            File::makeDirectory($destinationDir, 0755, true);
        }

        foreach ($albums as $slug => $data) {
            $this->command->info("Processing album: {$slug}");

            $newImagePaths = [];

            foreach ($data['images'] as $imagePath) {
                // Source path (remove leading slash)
                $sourcePath = public_path(ltrim($imagePath, '/'));
                
                if (File::exists($sourcePath)) {
                    $filename = basename($imagePath);
                    // Create a unique filename using slug to avoid collisions
                    $newFilename = $slug . '-' . $filename;
                    $destinationPath = $destinationDir . '/' . $newFilename;

                    File::copy($sourcePath, $destinationPath);
                    $newImagePaths[] = 'gallery-albums/' . $newFilename;
                } else {
                    $this->command->warn("Image not found: {$sourcePath}");
                }
            }

            Gallery::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'images' => $newImagePaths,
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }
    }
}
