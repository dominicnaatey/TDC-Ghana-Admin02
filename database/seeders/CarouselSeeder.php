<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CarouselItem;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CarouselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [ 
                'src' => "0.jpg",
                'description' => "TDC Ghana Ltd – Real Estate Leaders",
                'position' => "bottom-center"
            ],
            [ 
                'src' => "1.jpg",
                'description' => "Engineer Donates Official Portraits to TDC",
                'position' => "bottom-right"
            ],
            [ 
                'src' => "2.jpeg",
                'description' => "Minister Adjei Inaugurates New TDC Board",
                'position' => "bottom-center"
            ],
            [ 
                'src' => "3.jpg",
                'description' => "TDC Launches 24-Hour Services",
                'position' => "bottom-right"
            ],
            [ 
                'src' => "4.jpeg",
                'description' => "TDC Introduces Premium Services",
                'position' => "bottom-left"
            ],
            [ 
                'src' => "6.jpg",
                'description' => "TDC Expands 24/7 Service Access",
                'position' => "bottom-left"
            ],
            [ 
                'src' => "7.jpg",
                'description' => "TDC Strengthens Customer Support",
                'position' => "bottom-left"
            ],
            [ 
                'src' => "8.jpg",
                'description' => "TDC Holds National Prayer & Thanksgiving",
                'position' => "bottom-center"
            ],
            [ 
                'src' => "9.jpeg",
                'description' => "TDC Board Inspects Project Sites",
                'position' => "bottom-right"
            ],
            [ 
                'src' => "10.jpeg",
                'description' => "Board Members Review of Ongoing Works",
                'position' => "bottom-left"
            ],
            [ 
                'src' => "11.jpeg",
                'description' => "TDC Directors Assess Progress on Projects",
                'position' => "bottom-center"
            ],
            [ 
                'src' => "12.jpeg",
                'description' => "TDC Celebrates Workers on May Day",
                'position' => "bottom-right"
            ],
            [ 
                'src' => "13.jpeg",
                'description' => "Workers' Day Celebration at TDC",
                'position' => "bottom-left"
            ],
            [ 
                'src' => "14.jpg",
                'description' => "TDC Staff Recognized for Hard Work",
                'position' => "bottom-center"
            ],
            [ 
                'src' => "16.jpg",
                'description' => "Community Engagement Programs",
                'position' => "bottom-right"
            ],
            [ 
                'src' => "17.jpg",
                'description' => "TDC Supports Local Communities",
                'position' => "bottom-left"
            ],
            [ 
                'src' => "18.jpeg",
                'description' => "New Infrastructure Projects Launch",
                'position' => "bottom-center"
            ],
            [ 
                'src' => "19.jpg",
                'description' => "Sustainable Development Initiatives",
                'position' => "bottom-right"
            ],
            [ 
                'src' => "20.jpg",
                'description' => "Building a Better Future Together",
                'position' => "bottom-left"
            ]
        ];

        // Ensure storage directory exists
        if (!Storage::disk('public')->exists('carousel')) {
            Storage::disk('public')->makeDirectory('carousel');
        }

        foreach ($items as $index => $item) {
            $sourcePath = public_path('carousel/' . $item['src']);
            $destinationPath = storage_path('app/public/carousel/' . $item['src']);

            // Copy file if it exists in public but not in storage
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
            }

            CarouselItem::create([
                'image_path' => 'carousel/' . $item['src'],
                'description' => $item['description'],
                'position' => $item['position'],
                'is_active' => true,
                'sort_order' => $index,
            ]);
        }
    }
}
