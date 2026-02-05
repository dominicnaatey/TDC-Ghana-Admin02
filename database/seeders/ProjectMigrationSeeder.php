<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProjectMigrationSeeder extends Seeder
{
    public function run()
    {
        $projects = [
            [
                'id' => 1,
                'title' => "TDC Towers",
                'slug' => "tdc-towers",
                'description' => "TDC Towers is a 7-storey commercial building located in Tema, Community 2 between the Aggrey and Lumumba Roads and just opposite the Tema Community 2 Police Station. The structure, which is L-shaped, sits at the edge of Salifu Dagati Extension Street, facing the police station and parts of the Tema Harbour.",
                'location' => "Tema, Greater Accra Region",
                'status' => "completed",
                'start_date' => "2023-03-01",
                'end_date' => "2026-02-28",
                'budget' => 85000000,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project1/1.jpg",
                'project_type' => "Infrastructure",
                'is_featured' => true,
                'facilities' => [
                    "Ancillary Parking",
                    "Four (4) elevators",
                    "Three (3) Stairways",
                    "Disability ramp",
                    "Escape Stairways",
                    "Fully air-conditioned office and retail space",
                    "Underground and overhead water storage and supply",
                    "CCTV cameras available on each floor",
                    "Backup Generator of 2000 K.V.A",
                    "24 hour security service",
                    "Fire alarms and extinguishers available",
                    "Telephone, Cable & Fibre Optics available",
                ],
                'features' => [
                    "Open plan Office space",
                    "Ground Floor available for banking halls and retail outlets",
                    "1st to 2nd floor available for retail and restaurant",
                    "450 seater conference facility",
                    "Cafeteria available on the 7th floor",
                    "Cafeteria/Restaurant space to complement Conference Facility",
                ],
                'image_collection' => [
                    "/images/projects/project1/2.jpg",
                    "/images/projects/project1/3.jpg",
                    "/images/projects/project1/4.jpg",
                    "/images/projects/project1/5.jpg",
                    "/images/projects/project1/6.jpg",
                    "/images/projects/project1/7.jpg",
                ],
            ],
            [
                'id' => 2,
                'title' => "Community 26 Kpone Affordable Housing Project",
                'slug' => "community-26-kpone-affordable-housing",
                'description' => "TDC Ghana Ltd is pleased to announce that units of the Community 26 Kpone Affordable Housing Project are available for sale. This project offers various apartment types designed to meet diverse housing needs at affordable prices.",
                'location' => "Kpone, Greater Accra Region",
                'status' => "ongoing",
                'start_date' => "2024-01-01",
                'end_date' => "2025-12-31",
                'budget' => 15000000,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project3/1.jpg",
                'project_type' => "Housing",
                'is_featured' => true,
                'announcements' => [
                    "TDC Ghana Ltd, is pleased to announce that units of the Community 26 Kpone Affordable Housing Project are available for sale."
                ],
                'apartment_types' => [
                    [
                        'type' => "Studio",
                        'floor_area_sqm' => 30.485,
                    ],
                    [
                        'type' => "1 Bedroom",
                        'floor_area_sqm' => 42.9,
                    ],
                    [
                        'type' => "1 Bedroom (Special)",
                        'floor_area_sqm' => 60.837,
                    ],
                    [
                        'type' => "2 Bedrooms",
                        'floor_area_sqm' => 79.644,
                    ],
                ],
                'highlights' => "Applicants will be expected to pay before an apartment can be earmarked.",
                'payment_details' => [
                    'bank' => "Ghana Commercial Bank",
                    'account_number' => "1071130001798",
                    'currency' => "CEDI",
                ],
                'contact_info' => [
                    'mobile' => ["+233596914432", "+233504895302", "+233303202731"],
                    'telephone' => "+233303202731",
                    'whatsapp' => "+233552569887",
                ],
                'image_collection' => [
                    "/images/projects/project3/2.jpg",
                    "/images/projects/project3/3.jpg",
                    "/images/projects/project3/4.jpg",
                    "/images/projects/project5/2.jpg",
                    "/images/projects/project5/3.jpg"
                ],
            ],
            [
                'id' => 3,
                'title' => "Site 3 Apartment for Sale",
                'slug' => "site-3-apartment-for-sale",
                'description' => "With the successful completion of phase-I of TDC Development Company Limited's first 8-storey block of (2-Bedroom) Apartments, the Corporation is commencing the phase-II project comprising 4 blocks of 8-storey 3-bedroom apartments at Site 3, Community 1 Tema. This prime location is off the Tema Stadium Road, opposite the TDC Head Office.",
                'location' => "Site 3, Community 1, Tema",
                'landmark' => "Opposite TDC Head Office, off Tema Stadium Road",
                'status' => "completed",
                'start_date' => "2024-01-01",
                'end_date' => "2026-12-31",
                'budget' => 50000000,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project2/1.jpg",
                'project_type' => "Housing",
                'is_featured' => true,
                'phasing' => [
                    'phase_1' => "First 8-storey block of 2-Bedroom Apartments completed.",
                    'phase_2' => "Four blocks of 8-storey 3-Bedroom Apartments under development.",
                ],
                'key_features' => [
                    "Spacious Sitting Rooms and Bedrooms (Net floor area is 218 sq.m)",
                    "Secured Gated Community",
                    "Spacious, Secured and Paved car park",
                    "24-Hour Standby Generator",
                    "Standby Water Supply and Laundry Area",
                    "Access Control (With Audio / Video communication to Apartments)",
                    "Fully Fitted Kitchen (With Cooker Unit and Refrigerator)",
                    "Children's Playground",
                    "Supermarkets and Retail Stores provided",
                ],
                'image_collection' => ["/images/projects/project2/2.jpg", "/images/projects/project2/3.jpg"],
            ],
            [
                'id' => 4,
                'title' => "Luxury 3-Bedroom Airbnb Apartment Now Available in Tema – Comfort, Security, and Style Await!",
                'slug' => "site-3-luxury-3-bedroom-airbnb",
                'description' => "Experience luxury living at its finest with TDC Ghana Ltd’s exclusive Airbnb offering—a stunning 3-bedroom apartment located in Tema, Ghana. This beautifully designed apartment features a state-of-the-art kitchen, elegant living and dining areas, a lavish master suite, and two additional spacious bedrooms for your comfort.",
                'location' => "Site 3, Tema",
                'status' => "completed",
                'start_date' => "2024-01-01",
                'end_date' => "2025-06-30",
                'budget' => 8000000,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project4/1.JPG",
                'project_type' => "Hospitality",
                'is_featured' => true,
                'highlights' => "TDC Airbnb Luxury Apartments redefine comfort and elegance, offering guests a stylish retreat with modern amenities, top-tier security, and a serene environment—perfect for both short and long stays in Tema.",
                'category' => "Airbnb / Short-Stay",
                'features' => [
                    "24-hour standby generator",
                    "Reliable water supply",
                    "Access control with audio/video security",
                    "Elevator access",
                    "Paved car park",
                    "Secured gated community",
                    "Dedicated laundry area",
                ],
                'image_collection' => [
                    "/images/projects/project4/2.JPG",
                    "/images/projects/project4/2.JPG",
                    "/images/projects/project4/3.JPG",
                    "/images/projects/project4/4.JPG",
                    "/images/projects/project4/5.JPG",
                    "/images/projects/project4/6.JPG",
                    "/images/projects/project4/7.JPG",
                    "/images/projects/project4/8.JPG",
                    "/images/projects/project4/9.JPG",
                    "/images/projects/project4/10.JPG",
                    "/images/projects/project4/11.JPG",
                    "/images/projects/project4/12.JPG",
                    "/images/projects/project4/13.JPG",
                    "/images/projects/project4/14.JPG",
                    "/images/projects/project4/15.JPG",
                ],
            ],
            [
                'id' => 6,
                'title' => "15TH STOREY APARTMENT site 3",
                'slug' => "15th-storey-apartment-site-3",
                'description' => "15 Storey Apartments, Site 3: The building skins 27 apartments per block (26 two-bedroom and 1 executive 3-bedroom penthouse). Features include a modern façade with glass and concrete, two 8-passenger lifts, basement parking and utility storage, water storage, recreational space on the 13th floor, rooftop water storage, spacious ensuite rooms, open-plan living and dining with city views, two emergency staircases, and an executive penthouse on the 14th–15th floors with family area and roof terrace. Location – Site 3, Community 1, Tema.",
                'location' => "Site 3, Community 1, Tema",
                'status' => "planning",
                'start_date' => "2024-01-01",
                'end_date' => "2026-12-31",
                'budget' => 0,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project6/site 3, 15 storey 3d/1.jpg",
                'project_type' => "Housing",
                'is_featured' => false,
                'image_collection' => [
                    "/images/projects/project6/FLOOR PLANS/1.jpg",
                    "/images/projects/project6/FLOOR PLANS/2.jpg",
                    "/images/projects/project6/FLOOR PLANS/3.jpg",
                    "/images/projects/project6/FLOOR PLANS/4.jpg",
                    "/images/projects/project6/site 3, 15 storey 3d/1.jpg",
                    "/images/projects/project6/site 3, 15 storey 3d/2.jpg",
                    "/images/projects/project6/site 3, 15 storey 3d/3.png",
                ],
            ],
            [
                'id' => 7,
                'title' => "EVENT CENTER",
                'slug' => "event-center",
                'description' => "Purpose-built event center concept with flexible spaces for conferences, ceremonies, and community functions.",
                'location' => "Tema, Greater Accra Region",
                'status' => "planning",
                'start_date' => "2024-01-01",
                'end_date' => "2025-12-31",
                'budget' => 0,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project7/1.jpg",
                'project_type' => "Community",
                'is_featured' => false,
                'image_collection' => ["/images/projects/project7/2.jpg", "/images/projects/project7/3.jpg"],
            ],
            [
                'id' => 8,
                'title' => "kaizer Flat",
                'slug' => "kaizer-flat",
                'description' => "Kaizer Flat: High-rise residential development with multiple symmetrical towers and expansive balconies around a centralized vertical core. Typical floor plan arranged in a quad-unit configuration around dual staircases and twin lifts, designed for accessibility, safety, and structural efficiency.",
                'location' => "Tema, Greater Accra Region",
                'status' => "planning",
                'start_date' => "2024-01-01",
                'end_date' => "2026-12-31",
                'budget' => 0,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project8/kaizer 3ds/1.jpg",
                'project_type' => "Housing",
                'is_featured' => false,
                'image_collection' => [
                    "/images/projects/project8/floor plans/1.jpg",
                    "/images/projects/project8/floor plans/2.jpg",
                    "/images/projects/project8/kaizer 3ds/1.jpg",
                    "/images/projects/project8/kaizer 3ds/2.jpg",
                    "/images/projects/project8/kaizer 3ds/3.jpg",
                ],
            ],
            [
                'id' => 9,
                'title' => "ITALIAN FLAT",
                'slug' => "italian-flat",
                'description' => "Luxury Living Overlooking the Seaport\n\nRising elegantly in the heart of Tema Community 2, just a stone’s throw from the bustling harbor, Harbor View Residences offers a rare blend of modern architecture, coastal serenity, and city convenience. This 10-storey landmark residential development is designed for discerning homeowners and investors who value comfort, prestige, and panoramic views of the Tema seaport and the Atlantic coastline.\n\nArchitectural Elegance\n\nWith its striking façade of flowing balconies, bold red accents, and expansive glass panels, the building is not just a home but a statement of modern luxury. Its design captures abundant natural light and maximizes scenic vistas, making every apartment a front-row seat to the beauty of the sea and harbor skyline.\n\nSpacious & Functional Layouts\n\nEach floor hosts two premium 3-bedroom apartments (total floor area: 308.2 sqm per level), intelligently planned to balance privacy, comfort, and style.\n\nKey apartment highlights:\n- Grand Living Spaces: 35 sqm living rooms opening to wide sea-facing balconies.\n- Master Suites: Luxurious 18+ sqm ensuite bedrooms offering ultimate relaxation.\n- Modern Kitchens: Fully fitted 12 sqm kitchens with adjoining storage for efficiency.\n- Private Dining Areas: Perfect for family meals or entertaining guests.\n\nLifestyle & Location\n\nResidents will enjoy:\n- Uninterrupted Harbor & Ocean Views — wake up to the breathtaking sight of ships, the coastline, and fresh ocean breezes.\n- Prime Accessibility — minutes from Tema Harbor, business hubs, schools, and recreational centers.\n- Secure & Comfortable Living — with central stair halls, dual staircases, and well-planned circulation for convenience and safety.\n\nInvestment Appeal\n\nTema’s rapidly growing demand for upscale residential housing, especially in proximity to the harbor, makes Harbor View Residences a high-potential investment opportunity. Investors can expect strong returns through both rental yields and capital appreciation, as the project’s location ensures enduring value.\n\nHarbor View Residences: Where Modern Luxury Meets Coastal Living.\nYour exclusive gateway to a lifestyle of elegance, comfort, and unmatched views in Tema Community 2.",
                'location' => "Tema Community 2, Greater Accra Region",
                'status' => "planning",
                'start_date' => "2024-01-01",
                'end_date' => "2026-12-31",
                'budget' => 0,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project9/comm 2 habour view apt 3ds/3.jpg",
                'project_type' => "Housing",
                'is_featured' => false,
                'facilities' => [
                    "Sea-facing balconies",
                    "Ensuite master suites (18+ sqm)",
                    "Fully fitted kitchens (12 sqm) with storage",
                    "Private dining areas",
                    "Central stair halls",
                    "Dual staircases",
                    "Well-planned circulation for safety and convenience",
                ],
                'image_collection' => [
                    "/images/projects/project9/FLOOR PLAN/2.jpg",
                    "/images/projects/project9/FLOOR PLAN/3.jpg",
                    "/images/projects/project9/comm 2 habour view apt 3ds/1.jpg",
                    "/images/projects/project9/comm 2 habour view apt 3ds/2.jpg",
                    "/images/projects/project9/comm 2 habour view apt 3ds/3.jpg",
                ],
            ],
            [
                'id' => 10,
                'title' => "TDC CLUB HOUSE",
                'slug' => "tdc-club-house",
                'description' => "The TDC Clubhouse is a premier lifestyle and leisure destination designed to offer members and guests a perfect blend of comfort, recreation, and luxury. Nestled in a serene environment at Community 6, Tema in the Greater Accra Region, the clubhouse provides an inviting atmosphere for relaxation, socialization, and wellness. At the heart of the facility is a well-appointed guesthouse with elegant and comfortable accommodations. The restaurant serves a diverse menu of local and international cuisine prepared by skilled chefs and complemented by exceptional service. A versatile pavilion / multi-purpose space provides an ideal venue for corporate functions, private celebrations, and community gatherings with modern amenities. For sports and fitness enthusiasts, the clubhouse features a tennis court, squash court, fully equipped gym, and a swimming pool—promoting an active, healthy lifestyle. Guests can also unwind at the spa, which offers rejuvenating treatments designed to refresh both body and mind. Additional facilities and services are thoughtfully integrated to enhance the overall experience, making the TDC Clubhouse a vibrant hub for leisure, wellness, and community living.",
                'location' => "Community 6, Tema, Greater Accra Region",
                'status' => "planning",
                'start_date' => "2024-01-01",
                'end_date' => "2025-12-31",
                'budget' => 0,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project10/1.jpg",
                'project_type' => "Hospitality",
                'is_featured' => false,
                'facilities' => [
                    "Guest house (junior suite - 8, standard suite - 25, executive suite - 4)",
                    "Pavilion / Multi-Purpose Space",
                    "Recreational area (gym, spa, swimming pool, squash court & tennis court)",
                    "Commercial area",
                    "Back of House – Administration and general services",
                    "Parking area",
                    "Landscape areas",
                ],
                'features' => [
                    "Elegant guesthouse accommodations in a serene setting",
                    "Restaurant serving local and international cuisine",
                    "Versatile pavilion/multi-purpose event space",
                    "Fully equipped gym and swimming pool",
                    "Tennis court and squash court",
                    "Professional spa and wellness treatments",
                    "Community-focused leisure and wellness hub",
                ],
                'image_collection' => [
                    "/images/projects/project10/2.jpg",
                    "/images/projects/project10/3.jpg",
                    "/images/projects/project10/4.jpg",
                    "/images/projects/project10/5.jpg",
                    "/images/projects/project10/6.jpg",
                    "/images/projects/project10/7.jpg",
                ],
            ],
            [
                'id' => 11,
                'title' => "Oxygen City Housing Project in Ho",
                'slug' => "ho-residential-housing",
                'description' => "TDC Ghana Ltd. has announced plans to commence a residential housing project and related developments in Ho, the Volta Regional capital, marking the beginning of its nationwide expansion beyond Tema.\n\nThis initiative represents a significant milestone for the company, which until 2017 was legally restricted to operating within the 63-square-mile Tema Acquisition Area. Following a revision of its mandate, TDC can now operate across the country, with the Ho project serving as the first practical step in implementing this expanded role.\n\nAs part of preparations, a joint delegation from TDC and its sector ministry, the Ministry of Works, Housing and Water Resources, paid a courtesy call on Togbe Afede XIV, Agbogbomefia of the Asogli State. The visit was to formally brief him on the project and seek his blessing and guidance ahead of commencement.\n\nTDC Managing Director, Mr. Courage K. M. Nunekpeku, confirmed that the Ministry has allocated part of its land stock in Ho to the company for the construction of modern residential accommodation. “We believe it is time to extend our experience nationwide. Volta Region is our starting point, and we intend to move quickly to commence work this year,” he said.\n\nTogbe Afede XIV warmly welcomed the initiative, describing housing as a necessity across all regions. He underscored the project’s potential to ease the housing deficit, create employment opportunities, and attract investment into the Volta Region. He further expressed delight that the announcement coincides with President Mahama’s “Big Push” initiative, noting its great significance for the people of the region.\n\nDuring the visit, TDC made a donation to support the Asogli State Educational Fund and the upcoming Yam Festival.\n\nThe Ho project is expected to pave the way for TDC’s broader nationwide housing programme, aimed at reducing Ghana’s housing deficit and promoting inclusive urban development. Alongside the Volta Region, TDC has earmarked the Ashanti, Western, Central, and Eastern regions for the first phase of its expansion.",
                'location' => "Ho, Volta Region",
                'status' => "planning",
                'start_date' => "2025-01-01",
                'end_date' => "2027-12-31",
                'budget' => 0,
                'beneficiaries' => 0,
                'featured_image' => "/images/projects/project11/1.jpg",
                'project_type' => "Housing",
                'is_featured' => false,
                'image_collection' => [
                    "/images/projects/project11/2.jpg",
                    "/images/projects/project11/3.jpg",
                    "/images/projects/project11/4.jpg",
                    "/images/projects/project11/5.jpg",
                    "/images/projects/project11/6.jpg",
                ],
            ]
        ];

        foreach ($projects as $data) {
            $slug = $data['slug'];
            $this->command->info("Processing project: $slug");

            // Handle featured image
            $featuredImage = $this->moveImage($data['featured_image']);

            // Handle gallery
            $imageGallery = [];
            if (isset($data['image_collection'])) {
                foreach ($data['image_collection'] as $img) {
                    $moved = $this->moveImage($img);
                    if ($moved) {
                        $imageGallery[] = $moved;
                    }
                }
            }

            // Create or update project
            Project::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['title'],
                    'description' => $data['description'],
                    'cover_image_path' => $featuredImage,
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'is_published' => true,
                    'published_at' => now(),
                    'status' => $data['status'],
                    'project_type' => $data['project_type'],
                    'category' => $data['category'] ?? null,
                    'is_featured' => $data['is_featured'],
                    'location' => $data['location'],
                    'landmark' => $data['landmark'] ?? null,
                    'budget' => $data['budget'],
                    'beneficiaries' => $data['beneficiaries'],
                    'image_gallery' => $imageGallery,
                    'facilities' => $data['facilities'] ?? null,
                    'features' => $data['features'] ?? null,
                    'key_features' => $data['key_features'] ?? null,
                    'highlights' => $data['highlights'] ?? null,
                    'apartment_types' => $data['apartment_types'] ?? null,
                    'payment_details' => $data['payment_details'] ?? null,
                    'contact_info' => $data['contact_info'] ?? null,
                    'phasing' => $data['phasing'] ?? null,
                    'announcements' => $data['announcements'] ?? null,
                ]
            );
        }
    }

    private function moveImage($sourcePath)
    {
        if (!$sourcePath) return null;

        // Clean source path (remove leading slash if present)
        $cleanSourcePath = ltrim($sourcePath, '/');
        
        // Full physical path to source file in public directory
        $absoluteSourcePath = public_path($cleanSourcePath);

        if (!File::exists($absoluteSourcePath)) {
            $this->command->warn("Image not found: $absoluteSourcePath");
            return $sourcePath; // Keep original path if file missing
        }

        // Define destination relative to storage/app/public
        // We want to keep the same structure: images/projects/...
        // But usually storage path is 'projects/...' and public link maps to 'storage/projects/...'
        // Let's store it in 'projects/...' inside storage disk
        
        // Extract relative path parts. e.g. "images/projects/project1/1.jpg"
        // Let's store as "projects/project1/1.jpg" in storage
        
        // Regex to strip "images/" prefix if present
        $relativePath = preg_replace('/^images\//', '', $cleanSourcePath);
        
        // Destination in storage/app/public
        $destinationPath = $relativePath;
        $absoluteDestPath = storage_path("app/public/$destinationPath");

        // Ensure directory exists
        $destDir = dirname($absoluteDestPath);
        if (!File::exists($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        // Copy file
        File::copy($absoluteSourcePath, $absoluteDestPath);
        
        return $destinationPath;
    }
}
