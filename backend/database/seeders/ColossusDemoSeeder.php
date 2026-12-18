<?php

namespace Database\Seeders;

use App\Models\AdvisoryPillar;
use App\Models\Consultant;
use App\Models\ContentSection;
use App\Models\DeveloperPartner;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\SiteSetting;
use App\Models\TransitRoute;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ColossusDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@admin.com'],
            [
                'name' => 'Super Executive Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Hero 3-Slide Vertical Building Showcase
        $heroSlides = [
            [
                'index_label' => '01',
                'title' => 'Sudirman CBD Sanctuary',
                'kicker' => 'PRIVATE RESIDENCES · SUDIRMAN CBD',
                'description' => 'An architectural sanctuary crafted with Japanese precision and timeless tropical serenity.',
                'cta_label' => 'EXPLORE RESIDENCES',
                'cta_target' => '#page-3',
                'image_path' => '/assets/images/hero-bg-real.webp',
                'object_position' => 'center center',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'index_label' => '02',
                'title' => 'Twilight Sky Residences',
                'kicker' => 'ELEVATED SKYLINE LIVING',
                'description' => "Expansive private residences overlooking Jakarta's Golden Triangle from dusk until dawn.",
                'cta_label' => 'DISCOVER LOCATION',
                'cta_target' => '#page-2',
                'image_path' => '/assets/images/cta-bg-real.webp',
                'object_position' => 'center center',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'index_label' => '03',
                'title' => '3.3 Ha Botanical Sanctuary',
                'kicker' => '3.3 HA URBAN SANCTUARY',
                'description' => 'Botanical podium gardens, 50-meter horizon pool, and dual iconic towers at Kav. 2.',
                'cta_label' => 'EXPLORE FACILITIES',
                'cta_target' => '#page-4',
                'image_path' => '/assets/images/outdoor-real.webp',
                'object_position' => 'center center',
                'order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($heroSlides as $slide) {
            HeroSlide::updateOrCreate(['index_label' => $slide['index_label']], $slide);
        }

        // 3. Dynamic Content Sections
        $sections = [
            [
                'section_key' => 'hero',
                'eyebrow' => 'JAKARTA CBD PORTFOLIO',
                'title' => 'Life at the',
                'italic_part' => 'Highest',
                'subtitle' => 'Level',
                'cta_text' => 'SEARCH RESIDENCES',
                'order' => 1,
            ],
            [
                'section_key' => 'location',
                'eyebrow' => 'SUDIRMAN GOLDEN TRIANGLE',
                'title' => 'The Epicenter of',
                'italic_part' => 'Sudirman CBD',
                'subtitle' => "Positioned directly at Kav. 2 with immediate walking access to Dukuh Atas multimodal transit (MRT, LRT, Airport Rail Link) and Jakarta's premier financial corridor.",
                'image_path' => '/assets/images/location-aerial.jpg',
                'order' => 2,
            ],
            [
                'section_key' => 'portfolio',
                'eyebrow' => 'THE CURRENT PORTFOLIO',
                'title' => 'Featured',
                'italic_part' => 'Room Types',
                'subtitle' => 'Curated private residence portfolio at Two Sudirman Jakarta CBD.',
                'cta_text' => 'VIEW ALL (6)',
                'order' => 3,
            ],
            [
                'section_key' => 'sanctuary',
                'eyebrow' => 'SUDIRMAN CBD SANCTUARY',
                'title' => 'Sanctuary &',
                'italic_part' => 'Facilities',
                'subtitle' => "Elevated private club lounges, 50-meter horizon lap pools, and 3.3 hectares of botanical serenity right in Jakarta's most prestigious business boulevard.",
                'order' => 3,
            ],
            [
                'section_key' => 'advisory',
                'eyebrow' => 'JOINT VENTURE & DESIGN CONSORTIUM',
                'title' => 'Project Team &',
                'italic_part' => 'Consultants',
                'subtitle' => 'Engineered through an international alliance of world-renowned architectural, structural, interior, and botanical landscape practices.',
                'cta_text' => 'BOOK PRIVATE VIEWING',
                'order' => 4,
            ],
            [
                'section_key' => 'banner_break',
                'eyebrow' => 'BESPOKE CBD LIVING',
                'title' => 'Serene Living Above',
                'italic_part' => "Jakarta's Horizon",
                'image_path' => '/assets/images/cta-bg-real.webp',
                'order' => 5,
            ],
            [
                'section_key' => 'contact',
                'eyebrow' => 'PRIVATE CONSULTATION',
                'title' => 'Begin a',
                'italic_part' => 'Conversation',
                'subtitle' => 'Confidential, and without obligation. Jadwalkan kunjungan privat Anda ke Marketing Gallery Two Sudirman atau diskusikan preferensi unit langsung melalui WhatsApp.',
                'cta_text' => 'REQUEST PRIVATE CONSULTATION',
                'order' => 6,
            ],
        ];
        foreach ($sections as $sec) {
            ContentSection::updateOrCreate(['section_key' => $sec['section_key']], $sec);
        }

        // 4. Curated Residence Listings + Gallery Photos + Floor Plans
        $unitsData = [
            [
                'slug' => '2br-a',
                'code' => 'UNIT 2BR-A',
                'tag' => 'EXCLUSIVE',
                'title' => '2 Bedroom Type A Residence',
                'category' => '2 Bedroom',
                'zone_key' => 'Mid Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 10 – 28',
                'beds' => 2,
                'baths' => 2,
                'size' => '175 sqm',
                'facing' => 'North Facing • Thamrin & Monas',
                'price_num' => 14.5,
                'starting_price' => 'Rp 14.500.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/show-units/2br/2br_01.jpg',
                'view_image' => '/assets/images/views/high-zone-north-thamrin.jpg',
                'view_label' => 'North Facing Skyline View (Thamrin & Monas)',
                'description' => 'Sophisticated 2 Bedroom residence with private lift direct foyer and floor-to-ceiling acoustic glass overlooking Monas & Thamrin.',
                'specs' => [
                    ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
                    ['label' => 'Ceiling Height', 'val' => '3.2 meters clear floor-to-ceiling'],
                    ['label' => 'Living Flooring', 'val' => 'Imported Italian Marble Slab'],
                    ['label' => 'Kitchen', 'val' => 'Fully Fitted European Cabinetry & Appliances'],
                    ['label' => 'Sanitary Ware', 'val' => 'TOTO Neorest Smart Toilet & Grohe Brassware'],
                    ['label' => 'Glass Facade', 'val' => 'Double Glazed Acoustic Low-E Glass'],
                ],
                'order' => 1,
                'is_featured' => true,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/2br/2br_01.jpg', 'caption' => 'Grand Living Area & Balcony Horizon'],
                    ['image_path' => '/assets/images/show-units/2br/2br_02.jpg', 'caption' => 'Living & Dining Hall'],
                    ['image_path' => '/assets/images/show-units/2br/2br_03.jpg', 'caption' => 'Designer Show Kitchen'],
                    ['image_path' => '/assets/images/show-units/2br/2br_04.jpg', 'caption' => 'Master Suite Sanctuary'],
                    ['image_path' => '/assets/images/show-units/2br/2br_06.jpg', 'caption' => 'Master Marble Bathroom'],
                    ['image_path' => '/assets/images/show-units/2br/2br_10.jpg', 'caption' => 'Private Lift Foyer'],
                ],
                'plans' => [
                    ['name' => 'Type A (175 sqm)', 'size' => '175 sqm', 'image_path' => '/assets/images/floorplans/2br-type-a-175sqm.jpg'],
                    ['name' => 'Type D (176 sqm)', 'size' => '176 sqm', 'image_path' => '/assets/images/floorplans/2br-type-d-176sqm.jpg'],
                ],
            ],
            [
                'slug' => '2br-c',
                'code' => 'UNIT 2BR-C',
                'tag' => 'CORNER SUITE',
                'title' => '2 Bedroom Type C Corner',
                'category' => '2 Bedroom',
                'zone_key' => 'High Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 29 – 38',
                'beds' => 2,
                'baths' => 3,
                'size' => '192 sqm',
                'facing' => 'North-East • Menteng Horizon',
                'price_num' => 16.2,
                'starting_price' => 'Rp 16.200.000.000',
                'status' => 'Limited',
                'cover_image' => '/assets/images/bedroom2-real.webp',
                'view_image' => '/assets/images/views/high-zone-east-menteng.jpg',
                'view_label' => 'North-East Skyline View (Menteng Garden Canopy)',
                'description' => 'Corner high-zone 2 Bedroom residence featuring dual-aspect sunlight, expansive walk-in wardrobe, and private marble foyer.',
                'specs' => [
                    ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
                    ['label' => 'Ceiling Height', 'val' => '3.2 meters clear floor-to-ceiling'],
                    ['label' => 'Living Flooring', 'val' => 'Imported Italian Marble Slab'],
                    ['label' => 'Bedroom Flooring', 'val' => 'Engineered Natural Oak Parquet'],
                    ['label' => 'Sanitary Ware', 'val' => 'TOTO Neorest Smart Toilet & Grohe Brassware'],
                ],
                'order' => 2,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/2br/2br_04.jpg', 'caption' => 'Master Suite Sanctuary'],
                    ['image_path' => '/assets/images/show-units/2br/2br_05.jpg', 'caption' => 'Master Bedroom Lounge'],
                    ['image_path' => '/assets/images/show-units/2br/2br_07.jpg', 'caption' => 'Walk-in Wardrobe'],
                    ['image_path' => '/assets/images/show-units/2br/2br_11.jpg', 'caption' => 'Balcony Skyline Outlook'],
                ],
                'plans' => [
                    ['name' => 'Type C (192 sqm)', 'size' => '192 sqm', 'image_path' => '/assets/images/floorplans/2br-type-c-192sqm.jpg'],
                    ['name' => 'Type B (182 sqm)', 'size' => '182 sqm', 'image_path' => '/assets/images/floorplans/2br-type-b-182sqm.jpg'],
                ],
            ],
            [
                'slug' => '3br-a',
                'code' => 'UNIT 3BR-A',
                'tag' => 'SKY RESIDENCE',
                'title' => '3 Bedroom Executive Suite',
                'category' => '3 Bedroom',
                'zone_key' => 'Mid Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 25 – 42',
                'beds' => 3,
                'baths' => 3,
                'size' => '259 sqm',
                'facing' => 'South Facing • SCBD Skyline',
                'price_num' => 19.8,
                'starting_price' => 'Rp 19.800.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/bedroom3-real.webp',
                'view_image' => '/assets/images/views/high-zone-south-scbd.jpg',
                'view_label' => 'South Facing Skyline View (SCBD Financial Hub)',
                'description' => 'Expansive 3 Bedroom executive residence designed for multi-generational comfort with dual master suites and dry/wet gourmet kitchens.',
                'specs' => [
                    ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
                    ['label' => 'Ceiling Height', 'val' => '3.2 meters clear floor-to-ceiling'],
                    ['label' => 'Living Flooring', 'val' => 'Bookmatched Imported Italian Marble'],
                    ['label' => 'Kitchen', 'val' => 'European Premium Appliances & Quartz Island'],
                    ['label' => 'Air Conditioning', 'val' => 'Daikin VRV System with Fresh Air Filtration'],
                ],
                'order' => 3,
                'is_featured' => true,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/3br/3br_01.jpg', 'caption' => 'Expansive Living Pavilion'],
                    ['image_path' => '/assets/images/show-units/3br/3br_02.jpg', 'caption' => 'Formal Dining Salon'],
                    ['image_path' => '/assets/images/show-units/3br/3br_03.jpg', 'caption' => 'Show Island Kitchen'],
                    ['image_path' => '/assets/images/show-units/3br/3br_05.jpg', 'caption' => 'Master En-suite with Freestanding Tub'],
                ],
                'plans' => [
                    ['name' => 'Type A (259 sqm)', 'size' => '259 sqm', 'image_path' => '/assets/images/floorplans/3br-type-a-259sqm.jpg'],
                    ['name' => 'Type C (256 sqm)', 'size' => '256 sqm', 'image_path' => '/assets/images/floorplans/3br-type-c-256sqm.jpg'],
                ],
            ],
            [
                'slug' => '3br-b',
                'code' => 'UNIT 3BR-B',
                'tag' => 'DOUBLE MASTER',
                'title' => '3 Bedroom Type B Sky Wing',
                'category' => '3 Bedroom',
                'zone_key' => 'High Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 43 – 55',
                'beds' => 3,
                'baths' => 4,
                'size' => '277 sqm',
                'facing' => 'West Facing • Senayan Sunset',
                'price_num' => 22.4,
                'starting_price' => 'Rp 22.400.000.000',
                'status' => 'Limited',
                'cover_image' => '/assets/images/show-units/3br/3br_01.jpg',
                'view_image' => '/assets/images/views/high-zone-west-senayan.jpg',
                'view_label' => 'West Facing Sunset View (Senayan & GBK)',
                'description' => 'High-elevation 3 Bedroom sky residence enjoying unobstructed western sunset views over Senayan Stadium greens.',
                'specs' => [
                    ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
                    ['label' => 'Ceiling Height', 'val' => '3.3 meters clear floor-to-ceiling'],
                    ['label' => 'Living Flooring', 'val' => 'Bookmatched Imported Italian Marble'],
                    ['label' => 'Sanitary Ware', 'val' => 'TOTO Neorest Smart Toilets throughout'],
                ],
                'order' => 4,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/3br/3br_02.jpg', 'caption' => 'Formal Dining Salon'],
                    ['image_path' => '/assets/images/show-units/3br/3br_04.jpg', 'caption' => 'Master Suite Retreat'],
                    ['image_path' => '/assets/images/show-units/3br/3br_11.jpg', 'caption' => 'Gourmet Wet Kitchen'],
                    ['image_path' => '/assets/images/show-units/3br/3br_12.jpg', 'caption' => 'Sky Balcony Panorama'],
                ],
                'plans' => [
                    ['name' => 'Type B (277 sqm)', 'size' => '277 sqm', 'image_path' => '/assets/images/floorplans/3br-type-b-277sqm.jpg'],
                ],
            ],
            [
                'slug' => '4br-b',
                'code' => 'UNIT 4BR-B',
                'tag' => 'APEX SUITE',
                'title' => '4 Bedroom Apex Residence',
                'category' => '4 Bedroom',
                'zone_key' => 'Apex Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 45 – 62',
                'beds' => 4,
                'baths' => 5,
                'size' => '320 sqm',
                'facing' => '270° Sudirman & SCBD Panorama',
                'price_num' => 28.5,
                'starting_price' => 'Rp 28.500.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/bedroom4-real.webp',
                'view_image' => '/assets/images/views/high-zone-south-scbd.jpg',
                'view_label' => '270° Sudirman & SCBD Skyline Panorama',
                'description' => 'Grand corner apex residence crowning the skyline with formal 12-seater dining, private service wing, and covered sky terrace.',
                'specs' => [
                    ['label' => 'Private Lift', 'val' => 'Double Private Elevators with Access Card'],
                    ['label' => 'Ceiling Height', 'val' => '3.3 meters clear floor-to-ceiling'],
                    ['label' => 'Living Flooring', 'val' => 'Extra-Large Slab Italian Statuario Marble'],
                    ['label' => 'Kitchen', 'val' => 'Sub-Zero & Wolf / Gaggenau Appliance Package'],
                    ['label' => 'Smart Home', 'val' => 'Integrated Lighting & Climate Automation'],
                ],
                'order' => 5,
                'is_featured' => true,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/4br/4br_01.jpg', 'caption' => 'Grand Double-Sized Living Room'],
                    ['image_path' => '/assets/images/show-units/4br/4br_02.jpg', 'caption' => '12-Seater Formal Banquet Dining'],
                    ['image_path' => '/assets/images/show-units/4br/4br_03.jpg', 'caption' => 'Chef Show Kitchen with Marble Island'],
                    ['image_path' => '/assets/images/show-units/4br/4br_04.jpg', 'caption' => 'Presidential Master Suite'],
                    ['image_path' => '/assets/images/show-units/4br/4br_11.jpg', 'caption' => 'Expansive Covered Sky Terrace'],
                ],
                'plans' => [
                    ['name' => 'Type B (320 sqm)', 'size' => '320 sqm', 'image_path' => '/assets/images/floorplans/4br-type-b-320sqm.jpg'],
                    ['name' => 'Type A (308 sqm)', 'size' => '308 sqm', 'image_path' => '/assets/images/floorplans/4br-type-a-308sqm.jpg'],
                ],
            ],
            [
                'slug' => 'penthouse',
                'code' => 'SKY-PH',
                'tag' => 'CROWN DUPLEX',
                'title' => 'The Presidential Sky Penthouse',
                'category' => 'Penthouse',
                'zone_key' => 'Apex Zone',
                'zone_label' => 'LEVEL 63 – 70 • HIGHEST SKYDECK',
                'beds' => 5,
                'baths' => 6,
                'size' => '550 sqm',
                'facing' => '360° Unobstructed Jakarta Skyline',
                'price_num' => 58.0,
                'starting_price' => 'Rp 58.000.000.000',
                'status' => 'Signature',
                'cover_image' => '/assets/images/lifestyle-real.webp',
                'view_image' => '/assets/images/views/high-zone-north-thamrin.jpg',
                'view_label' => 'Level 70 360-Degree Panoramic Horizon',
                'description' => "Monumental double-volume sky mansion crowning Southeast Asia's highest residential tower with private plunge pool and 360° skyline panorama.",
                'specs' => [
                    ['label' => 'Elevation', 'val' => "Southeast Asia's Highest Skydeck on Level 70"],
                    ['label' => 'Elevators', 'val' => 'Dedicated Direct High-Speed Penthouse Elevators'],
                    ['label' => 'Ceiling Height', 'val' => 'Double Volume Heights up to 6.5 meters'],
                    ['label' => 'Outdoor Sanctuary', 'val' => 'Private Plunge Pool & Sky Garden Terrace'],
                ],
                'order' => 6,
                'is_featured' => true,
                'photos' => [
                    ['image_path' => '/assets/images/penthouse-real.webp', 'caption' => 'Tower Crown & Penthouse Architectural Splendor'],
                    ['image_path' => '/assets/images/show-units/living-room-luxury-interior.jpg', 'caption' => 'Monumental Double-Volume Living Hall'],
                    ['image_path' => '/assets/images/show-units/luxury-living-interior.jpg', 'caption' => 'Private Sky Deck with Panoramic Horizon'],
                ],
                'plans' => [
                    ['name' => 'Tower Elevation & Sky Zones', 'size' => '550+ sqm', 'image_path' => '/assets/images/floorplans/tower-elevation-zones.jpg'],
                ],
            ],
        ];

        foreach ($unitsData as $u) {
            $photos = $u['photos'];
            $plans = $u['plans'];
            unset($u['photos'], $u['plans']);

            $unit = UnitType::updateOrCreate(['slug' => $u['slug']], $u);

            if ($unit->galleryPhotos()->count() === 0) {
                foreach ($photos as $i => $p) {
                    $unit->galleryPhotos()->create([
                        'image_path' => $p['image_path'],
                        'caption' => $p['caption'],
                        'order' => $i + 1,
                    ]);
                }
            }

            if ($unit->floorPlans()->count() === 0) {
                foreach ($plans as $i => $fp) {
                    $unit->floorPlans()->create([
                        'name' => $fp['name'],
                        'size' => $fp['size'],
                        'image_path' => $fp['image_path'],
                        'order' => $i + 1,
                    ]);
                }
            }
        }

        // 5. Sanctuary & Facilities Portrait Cards
        $facilities = [
            [
                'slug' => 'wellness',
                'count_label' => 'OLYMPIC POOL & TERRACE',
                'title' => '50m Horizon Infinity Pool',
                'description' => 'Cantilevered lap pool overlooking Jakarta skyline with sunset sky deck and private cabanas.',
                'image_path' => '/assets/images/clean/pool-horizon-clean.jpg',
                'gallery' => [
                    ['src' => '/assets/images/clean/pool-horizon-clean.jpg', 'label' => '50m Olympic Horizon Infinity Pool'],
                    ['src' => '/assets/images/cta-bg-real.webp', 'label' => 'Twilight Horizon Viewing Terrace'],
                ],
                'order' => 1,
            ],
            [
                'slug' => 'sanctuary',
                'count_label' => 'WELLNESS & 3.3 HA PARK',
                'title' => 'Fitness & Jogging Sanctuary',
                'description' => 'Panoramic Technogym studio, outdoor sports court, and landscaped botanical jogging track.',
                'image_path' => '/assets/images/clean/gym-wellness-clean.jpg',
                'gallery' => [
                    ['src' => '/assets/images/clean/gym-wellness-clean.jpg', 'label' => 'Technogym Panoramic Fitness Suite'],
                    ['src' => '/assets/images/outdoor-real.webp', 'label' => '3.3 Ha Botanical Park & Sports Court'],
                ],
                'order' => 2,
            ],
            [
                'slug' => 'lifestyle',
                'count_label' => 'LEVEL 42 SKY CLUB',
                'title' => 'Sky Lounge & Boardroom',
                'description' => 'Sculptural residents club lounge, private reception salons, and executive boardroom suites.',
                'image_path' => '/assets/images/lifestyle-real.webp',
                'gallery' => [
                    ['src' => '/assets/images/lifestyle-real.webp', 'label' => 'Sky Lounge Salon Level 42'],
                    ['src' => '/assets/images/facilities/sky-terrace-level42.jpg', 'label' => 'Executive Boardroom & Private Lounge'],
                ],
                'order' => 3,
            ],
            [
                'slug' => 'private-salons',
                'count_label' => 'BESPOKE ENTERTAINING · LV. 42',
                'title' => 'Wine Cellar, Cigar Lounge & Dining',
                'description' => 'Private temperature-controlled wine cellar, cognac & cigar salon, and bespoke 12-seater skyline dining room.',
                'image_path' => '/assets/images/clean/wine-cellar-clean.jpg',
                'gallery' => [
                    ['src' => '/assets/images/clean/wine-cellar-clean.jpg', 'label' => 'Private Wine Cellar & Tasting Lounge'],
                    ['src' => '/assets/images/clean/cigar-lounge-clean.jpg', 'label' => 'Cigar Lounge & Whisky Salon'],
                    ['src' => '/assets/images/clean/private-dining-clean.jpg', 'label' => 'Private Dining Room · Level 42'],
                ],
                'order' => 4,
            ],
        ];
        foreach ($facilities as $f) {
            Facility::updateOrCreate(['slug' => $f['slug']], $f);
        }

        // 6. Transit Accessibility Milestones
        if (TransitRoute::count() === 0) {
            $routes = [
                ['mins' => '5 Mins', 'label' => 'Bundaran HI · Plaza Indonesia', 'map_url' => 'https://www.google.com/maps/dir/Two+Sudirman,+Jl.+Jend.+Sudirman+Kav.+2,+Jakarta/Plaza+Indonesia,+Jakarta/', 'order' => 1],
                ['mins' => '8 Mins', 'label' => 'Dukuh Atas MRT · LRT • Rail Link', 'map_url' => 'https://www.google.com/maps/dir/Two+Sudirman,+Jl.+Jend.+Sudirman+Kav.+2,+Jakarta/Stasiun+Dukuh+Atas+BNI,+Jakarta/', 'order' => 2],
                ['mins' => '12 Mins', 'label' => 'SCBD Hub · Pacific Place', 'map_url' => 'https://www.google.com/maps/dir/Two+Sudirman,+Jl.+Jend.+Sudirman+Kav.+2,+Jakarta/Pacific+Place+Mall,+SCBD,+Jakarta/', 'order' => 3],
                ['mins' => '15 Mins', 'label' => 'Senayan Golf · Plaza Senayan', 'map_url' => 'https://www.google.com/maps/dir/Two+Sudirman,+Jl.+Jend.+Sudirman+Kav.+2,+Jakarta/Plaza+Senayan,+Jakarta/', 'order' => 4],
            ];
            foreach ($routes as $r) {
                TransitRoute::create($r);
            }
        }

        // 7. Personal Advisory Pillars
        if (AdvisoryPillar::count() === 0) {
            $pillars = [
                ['icon' => 'key', 'title' => 'Private Acquisitions', 'description' => 'Bespoke guidance across floor zone selection, panoramic skyline orientation, and priority unit allocations.', 'order' => 1],
                ['icon' => 'trend', 'title' => 'Private Show Unit Tour', 'description' => 'Scheduled by-appointment walkthroughs at the Marketing Gallery to inspect 2BR, 3BR, and 4BR materiality.', 'order' => 2],
                ['icon' => 'landmark', 'title' => 'Payment Structuring', 'description' => 'Transparent acquisition simulations covering cash, progressive developer installments, and priority mortgage facilities.', 'order' => 3],
                ['icon' => 'chart', 'title' => 'End-to-End Handover Care', 'description' => 'Dedicated confidential handling from unit reservation and legal verification through final key handover.', 'order' => 4],
            ];
            foreach ($pillars as $p) {
                AdvisoryPillar::create($p);
            }
        }

        // 8. Joint Venture Developers
        $partners = [
            ['name' => 'Mitsubishi Estate', 'role' => 'Joint Venture Lead Developer', 'logo_path' => '/assets/images/logo-mitsubishi-clean.svg', 'dark_logo_path' => '/assets/images/logo-mitsubishi-dark.svg', 'order' => 1],
            ['name' => 'Taspen Properti Indonesia', 'role' => 'Joint Venture Developer Partner', 'logo_path' => '/assets/images/logo-taspen-clean.svg', 'dark_logo_path' => '/assets/images/logo-taspen-dark.svg', 'order' => 2],
            ['name' => 'Benhil Property Development', 'role' => 'Development Shareholder', 'logo_path' => '/assets/images/logo-benhil-clean.svg', 'dark_logo_path' => '/assets/images/logo-benhil-dark.svg', 'order' => 3],
        ];
        foreach ($partners as $dp) {
            DeveloperPartner::updateOrCreate(['name' => $dp['name']], $dp);
        }

        // 9. Global Design Consortium
        if (Consultant::count() === 0) {
            $consortium = [
                ['name' => 'NBBJ, USA', 'role' => 'Main Architect', 'order' => 1],
                ['name' => 'ARUP, UK', 'role' => 'Structural & Seismic', 'order' => 2],
                ['name' => 'Super Potato, Japan', 'role' => 'Interior Architecture', 'order' => 3],
                ['name' => 'TROP, Thailand', 'role' => '3.3 Ha Landscape', 'order' => 4],
                ['name' => 'Surbana Jurong, Singapore', 'role' => 'M&E Infrastructure', 'order' => 5],
            ];
            foreach ($consortium as $c) {
                Consultant::create($c);
            }
        }

        // 10. Site, Contact & SEO Settings
        $settings = [
            // Contact & General
            ['key' => 'brand_name', 'value' => 'TWO SUDIRMAN', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '6281111800372', 'group' => 'contact'],
            ['key' => 'whatsapp_display', 'value' => '+62 811 1180 0372', 'group' => 'contact'],
            ['key' => 'office_phone', 'value' => '+62 21 5084 7138', 'group' => 'contact'],
            ['key' => 'official_email', 'value' => 'inquiries@twosudirman.co.id', 'group' => 'contact'],
            ['key' => 'office_address', 'value' => 'Jl. Jend. Sudirman Kav. 2, Jakarta Pusat 10220, Indonesia', 'group' => 'contact'],
            ['key' => 'viewing_hours', 'value' => 'Senin – Minggu · 09:00 – 19:00 WIB (Private Appointment)', 'group' => 'contact'],
            ['key' => 'copyright_text', 'value' => '© 2026 Two Sudirman Private Portfolio. All rights reserved.', 'group' => 'general'],
            ['key' => 'developer_credits', 'value' => 'Developed by Mitsubishi Estate · Taspen Properti · Benhil Property', 'group' => 'general'],
            ['key' => 'footer_insights_title', 'value' => 'Market Insights, Delivered', 'group' => 'general'],
            ['key' => 'footer_insights_desc', 'value' => 'Curated updates on Two Sudirman Jakarta CBD availability, private viewing openings, and exclusive pre-market releases.', 'group' => 'general'],
            ['key' => 'nav_location_label', 'value' => 'LOCATION', 'group' => 'general'],
            ['key' => 'nav_location_url', 'value' => '#page-2', 'group' => 'general'],
            ['key' => 'nav_concept_label', 'value' => 'CONCEPT', 'group' => 'general'],
            ['key' => 'nav_concept_url', 'value' => '#page-4', 'group' => 'general'],
            ['key' => 'nav_units_label', 'value' => 'UNITS', 'group' => 'general'],
            ['key' => 'nav_units_url', 'value' => '#page-3', 'group' => 'general'],
            ['key' => 'book_link_url', 'value' => '#page-6', 'group' => 'general'],

            // Comprehensive SEO Settings
            ['key' => 'seo_title', 'value' => 'Two Sudirman — Private Residences & Luxury Portfolio Jakarta CBD', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Curated luxury apartment portfolio at Two Sudirman Private Residences, Jakarta CBD. 2BR, 3BR, 4BR & Presidential Sky Penthouse by Mitsubishi Estate.', 'group' => 'seo'],
            ['key' => 'seo_keywords', 'value' => 'Two Sudirman, apartemen mewah Jakarta CBD, luxury residences Sudirman, Mitsubishi Estate Jakarta, penthouse Jakarta Pusat', 'group' => 'seo'],
            ['key' => 'seo_author', 'value' => 'Two Sudirman Private Portfolio', 'group' => 'seo'],
            ['key' => 'seo_robots', 'value' => 'index, follow', 'group' => 'seo'],
            ['key' => 'seo_canonical_url', 'value' => 'https://twosudirman.co.id', 'group' => 'seo'],
            ['key' => 'og_title', 'value' => 'Two Sudirman — Private Residences & Luxury Portfolio', 'group' => 'seo'],
            ['key' => 'og_description', 'value' => 'Exclusive 3.3-hectare urban sanctuary in Jakarta CBD. Explore private residences, architectural floor plans, and schedule your private viewing.', 'group' => 'seo'],
            ['key' => 'og_image', 'value' => '/assets/images/hero-bg-real.webp', 'group' => 'seo'],
            ['key' => 'og_type', 'value' => 'website', 'group' => 'seo'],
            ['key' => 'twitter_card', 'value' => 'summary_large_image', 'group' => 'seo'],
            ['key' => 'google_site_verification', 'value' => '', 'group' => 'seo'],
            ['key' => 'google_analytics_id', 'value' => '', 'group' => 'seo'],
            ['key' => 'gtm_id', 'value' => '', 'group' => 'seo'],
            ['key' => 'meta_pixel_id', 'value' => '', 'group' => 'seo'],
            ['key' => 'schema_type', 'value' => 'ApartmentComplex', 'group' => 'seo'],
            ['key' => 'schema_price_range', 'value' => 'Rp 14.5 M – Rp 58 M', 'group' => 'seo'],
        ];

        foreach ($settings as $st) {
            SiteSetting::updateOrCreate(['key' => $st['key']], $st);
        }
    }
}
