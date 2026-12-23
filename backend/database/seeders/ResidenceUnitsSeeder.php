<?php

namespace Database\Seeders;

use App\Models\UnitType;
use Illuminate\Database\Seeder;

class ResidenceUnitsSeeder extends Seeder
{
    /**
     * Complete residence unit catalog (2BR Types A-E, 3BR Types A-C, 4BR & Penthouse)
     * aligned with twosudirmanjakarta.id.
     */
    public static function getUnitsCatalog(): array
    {
        $shared2brSpecs = [
            ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
            ['label' => 'Ceiling Height', 'val' => '3.2m – 3.5m clear floor-to-ceiling'],
            ['label' => 'Living Flooring', 'val' => 'Imported Italian Statuario Marble Slab'],
            ['label' => 'Bedroom Flooring', 'val' => 'Engineered Natural Oak Parquet'],
            ['label' => 'Kitchen', 'val' => 'Fully Fitted European Cabinetry & Appliances'],
            ['label' => 'Sanitary Ware', 'val' => 'TOTO Neorest Smart Toilet & Grohe Brassware'],
            ['label' => 'Glass Facade', 'val' => 'Double Glazed Acoustic Low-E Performance Glass'],
            ['label' => 'Air Conditioning', 'val' => 'Daikin VRV System with Smart Climate Control'],
        ];

        $shared3brSpecs = [
            ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
            ['label' => 'Ceiling Height', 'val' => '3.2m – 3.5m clear floor-to-ceiling'],
            ['label' => 'Living Flooring', 'val' => 'Bookmatched Imported Italian Marble'],
            ['label' => 'Bedroom Flooring', 'val' => 'Engineered Natural Oak Parquet'],
            ['label' => 'Kitchen', 'val' => 'Dry Show Kitchen Island & Wet Service Kitchen'],
            ['label' => 'Sanitary Ware', 'val' => 'TOTO Neorest Smart Toilets throughout'],
            ['label' => 'Glass Facade', 'val' => 'Double Glazed Acoustic Low-E Performance Glass'],
            ['label' => 'Air Conditioning', 'val' => 'Daikin VRV System with Fresh Air Filtration'],
        ];

        $all2brPlans = [
            '2br-a' => ['name' => 'Type A (175 sqm)', 'size' => '175 sqm', 'image_path' => '/assets/images/floorplans/2br-type-a-175sqm.jpg'],
            '2br-b' => ['name' => 'Type B (182 sqm)', 'size' => '182 sqm', 'image_path' => '/assets/images/floorplans/2br-type-b-182sqm.jpg'],
            '2br-c' => ['name' => 'Type C (192 sqm)', 'size' => '192 sqm', 'image_path' => '/assets/images/floorplans/2br-type-c-192sqm.jpg'],
            '2br-d' => ['name' => 'Type D (176 sqm)', 'size' => '176 sqm', 'image_path' => '/assets/images/floorplans/2br-type-d-176sqm.jpg'],
            '2br-e' => ['name' => 'Type E (175 sqm)', 'size' => '175 sqm', 'image_path' => '/assets/images/floorplans/2br-type-e-175sqm.jpg'],
        ];

        $all3brPlans = [
            '3br-a' => ['name' => 'Type A (259 sqm)', 'size' => '259 sqm', 'image_path' => '/assets/images/floorplans/3br-type-a-259sqm.jpg'],
            '3br-b' => ['name' => 'Type B (277 sqm)', 'size' => '277 sqm', 'image_path' => '/assets/images/floorplans/3br-type-b-277sqm.jpg'],
            '3br-c' => ['name' => 'Type C (256 sqm)', 'size' => '256 sqm', 'image_path' => '/assets/images/floorplans/3br-type-c-256sqm.jpg'],
        ];

        $prioritizePlan = static function (array $map, string $primaryKey): array {
            $ordered = [$map[$primaryKey]];
            foreach ($map as $key => $plan) {
                if ($key !== $primaryKey) {
                    $ordered[] = $plan;
                }
            }
            return $ordered;
        };

        return [
            [
                'slug' => '2br-a',
                'code' => 'UNIT 2BR-A',
                'tag' => 'SHOW UNIT · TYPE A',
                'title' => '2 Bedroom Type A Residence',
                'category' => '2 Bedroom',
                'zone_key' => 'Mid Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 10 – 38',
                'beds' => 2,
                'baths' => 2,
                'size' => '175 sqm',
                'facing' => 'North Facing • Thamrin & Monas',
                'price_num' => 14.5,
                'starting_price' => 'Rp 14.500.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/show-units/2br/2br_01.jpg',
                'view_image' => '/assets/images/views/high-zone-north-thamrin.jpg',
                'view_label' => 'North Thamrin & Monas Horizon (Keyplan 01 / 2A)',
                'description' => 'Signature 2 Bedroom Show Unit layout (SGA 175 sqm) with private lift lobby direct foyer, Statuario marble living-dining salon, balcony, master suite with walk-in closet & soaking tub, plus powder room and service quarters.',
                'specs' => $shared2brSpecs,
                'order' => 1,
                'is_featured' => true,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/2br/2br_01.jpg', 'caption' => 'Grand Living Area & City Horizon Window'],
                    ['image_path' => '/assets/images/show-units/2br/2br_02.jpg', 'caption' => 'Open-Plan Dining & Foyer Area'],
                    ['image_path' => '/assets/images/show-units/2br/2br_03.jpg', 'caption' => 'Grand Marble Living Room Lounge'],
                    ['image_path' => '/assets/images/show-units/2br/2br_04.jpg', 'caption' => 'Master Suite with Floor-to-Ceiling Facade'],
                    ['image_path' => '/assets/images/show-units/2br/2br_05.jpg', 'caption' => 'Master Bedroom Study & Vanity Corner'],
                    ['image_path' => '/assets/images/show-units/2br/2br_06.jpg', 'caption' => 'Master Ensuite with Italian Marble Slab'],
                    ['image_path' => '/assets/images/show-units/2br/2br_07.jpg', 'caption' => 'Gourmet Kitchen Island & Sub-Zero Suite'],
                    ['image_path' => '/assets/images/show-units/2br/2br_08.jpg', 'caption' => 'Designer Marble Kitchen Backsplash'],
                    ['image_path' => '/assets/images/show-units/2br/2br_09.jpg', 'caption' => 'Master Walk-in Wardrobe System'],
                    ['image_path' => '/assets/images/show-units/2br/2br_10.jpg', 'caption' => 'Private Lift Lobby Direct Foyer'],
                    ['image_path' => '/assets/images/show-units/2br/2br_11.jpg', 'caption' => 'Balcony Skyline Outlook'],
                    ['image_path' => '/assets/images/show-units/2br/2br_12.jpg', 'caption' => 'Double Marble Vanity & Backlit Mirror'],
                    ['image_path' => '/assets/images/show-units/2br/2br_13.jpg', 'caption' => 'Powder Room with Designer Fixtures'],
                    ['image_path' => '/assets/images/show-units/2br/2br_14.jpg', 'caption' => 'Second Bedroom with CBD View'],
                ],
                'plans' => $prioritizePlan($all2brPlans, '2br-a'),
            ],
            [
                'slug' => '2br-b',
                'code' => 'UNIT 2BR-B',
                'tag' => 'TYPE B SUITE',
                'title' => '2 Bedroom Type B Residence',
                'category' => '2 Bedroom',
                'zone_key' => 'Mid Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 10 – 38',
                'beds' => 2,
                'baths' => 2,
                'size' => '182 sqm',
                'facing' => 'South Facing • Sudirman & SCBD',
                'price_num' => 15.2,
                'starting_price' => 'Rp 15.200.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/show-units/2br/2br_03.jpg',
                'view_image' => '/assets/images/views/mid-zone-south-scbd.jpg',
                'view_label' => 'South Sudirman & SCBD Horizon (Keyplan 02 / 2B)',
                'description' => 'Corner south-facing 2 Bedroom residence (SGA 182 sqm) offering spacious living-dining entertaining deck, wide balcony overlooking SCBD, master bedroom with double vanity ensuite, and dedicated service entrance.',
                'specs' => $shared2brSpecs,
                'order' => 2,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/2br/2br_03.jpg', 'caption' => 'Grand Marble Living Room Lounge'],
                    ['image_path' => '/assets/images/show-units/2br/2br_02.jpg', 'caption' => 'Open-Plan Dining & Foyer Area'],
                    ['image_path' => '/assets/images/show-units/2br/2br_07.jpg', 'caption' => 'Gourmet Kitchen Island & Sub-Zero Suite'],
                    ['image_path' => '/assets/images/show-units/2br/2br_08.jpg', 'caption' => 'Designer Marble Kitchen Backsplash'],
                    ['image_path' => '/assets/images/show-units/2br/2br_04.jpg', 'caption' => 'Master Suite Sanctuary'],
                    ['image_path' => '/assets/images/show-units/2br/2br_12.jpg', 'caption' => 'Double Marble Vanity & Backlit Mirror'],
                    ['image_path' => '/assets/images/show-units/2br/2br_14.jpg', 'caption' => 'Second Bedroom with CBD View'],
                ],
                'plans' => $prioritizePlan($all2brPlans, '2br-b'),
            ],
            [
                'slug' => '2br-c',
                'code' => 'UNIT 2BR-C',
                'tag' => 'CORNER SUITE · TYPE C',
                'title' => '2 Bedroom Type C Corner',
                'category' => '2 Bedroom',
                'zone_key' => 'High Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 28 – 58',
                'beds' => 2,
                'baths' => 3,
                'size' => '192 sqm',
                'facing' => 'North-East • Thamrin & Menteng',
                'price_num' => 16.2,
                'starting_price' => 'Rp 16.200.000.000',
                'status' => 'Limited',
                'cover_image' => '/assets/images/bedroom2-real.webp',
                'view_image' => '/assets/images/views/high-zone-east-menteng.jpg',
                'view_label' => 'North-East Thamrin & Menteng View (Keyplan 03 / 2C)',
                'description' => 'Largest 2 Bedroom layout (SGA 192 sqm) positioned on upper levels 28–58 with dual-aspect daylight, expansive kitchen island, generous walk-in wardrobe, powder room, and panoramic skyline balcony.',
                'specs' => $shared2brSpecs,
                'order' => 3,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/bedroom2-real.webp', 'caption' => 'Type C Signature Residence Interior'],
                    ['image_path' => '/assets/images/show-units/2br/2br_04.jpg', 'caption' => 'Master Suite with Floor-to-Ceiling Facade'],
                    ['image_path' => '/assets/images/show-units/2br/2br_05.jpg', 'caption' => 'Master Bedroom Study & Vanity Corner'],
                    ['image_path' => '/assets/images/show-units/2br/2br_09.jpg', 'caption' => 'Master Walk-in Wardrobe System'],
                    ['image_path' => '/assets/images/show-units/2br/2br_11.jpg', 'caption' => 'Balcony Skyline Outlook'],
                    ['image_path' => '/assets/images/show-units/2br/2br_13.jpg', 'caption' => 'Powder Room with Designer Fixtures'],
                ],
                'plans' => $prioritizePlan($all2brPlans, '2br-c'),
            ],
            [
                'slug' => '2br-d',
                'code' => 'UNIT 2BR-D',
                'tag' => 'TYPE D RESIDENCE',
                'title' => '2 Bedroom Type D Residence',
                'category' => '2 Bedroom',
                'zone_key' => 'Mid Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 10 – 38',
                'beds' => 2,
                'baths' => 2,
                'size' => '176 sqm',
                'facing' => 'South Facing • Sudirman CBD',
                'price_num' => 14.8,
                'starting_price' => 'Rp 14.800.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/show-units/2br/2br_02.jpg',
                'view_image' => '/assets/images/views/mid-zone-south-scbd.jpg',
                'view_label' => 'South Sudirman Financial Horizon (Keyplan 05 / 2D)',
                'description' => 'Well-proportioned south-oriented 2 Bedroom layout (SGA 176 sqm) featuring private lift foyer, dedicated storage room, open living-dining lounge with deep balcony, and en-suite bathrooms in both bedrooms.',
                'specs' => $shared2brSpecs,
                'order' => 4,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/2br/2br_02.jpg', 'caption' => 'Open-Plan Dining & Foyer Area'],
                    ['image_path' => '/assets/images/show-units/2br/2br_01.jpg', 'caption' => 'Living Area & City Horizon Window'],
                    ['image_path' => '/assets/images/show-units/2br/2br_08.jpg', 'caption' => 'Designer Marble Kitchen Backsplash'],
                    ['image_path' => '/assets/images/show-units/2br/2br_06.jpg', 'caption' => 'Master Ensuite with Italian Marble Slab'],
                    ['image_path' => '/assets/images/show-units/2br/2br_10.jpg', 'caption' => 'Private Lift Lobby Direct Foyer'],
                    ['image_path' => '/assets/images/show-units/2br/2br_14.jpg', 'caption' => 'Second Bedroom with CBD View'],
                ],
                'plans' => $prioritizePlan($all2brPlans, '2br-d'),
            ],
            [
                'slug' => '2br-e',
                'code' => 'UNIT 2BR-E',
                'tag' => 'TYPE E RESIDENCE',
                'title' => '2 Bedroom Type E Residence',
                'category' => '2 Bedroom',
                'zone_key' => 'Low Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 6 – 25',
                'beds' => 2,
                'baths' => 2,
                'size' => '175 sqm',
                'facing' => 'North Facing • Thamrin & Monas',
                'price_num' => 14.5,
                'starting_price' => 'Rp 14.500.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/show-units/2br/2br_04.jpg',
                'view_image' => '/assets/images/views/low-zone-north-thamrin.jpg',
                'view_label' => 'North Thamrin & Park Horizon (Keyplan 03 / 2E)',
                'description' => 'Exclusive Low-to-Mid Zone 2 Bedroom layout (SGA 175 sqm, Levels 6–25) overlooking northern Thamrin avenue and the 3.3-hectare botanical sanctuary podium with private lift foyer and service wing.',
                'specs' => $shared2brSpecs,
                'order' => 5,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/2br/2br_04.jpg', 'caption' => 'Master Suite with Floor-to-Ceiling Facade'],
                    ['image_path' => '/assets/images/show-units/2br/2br_01.jpg', 'caption' => 'Living Area & City Horizon Window'],
                    ['image_path' => '/assets/images/show-units/2br/2br_05.jpg', 'caption' => 'Master Bedroom Study & Vanity Corner'],
                    ['image_path' => '/assets/images/show-units/2br/2br_07.jpg', 'caption' => 'Gourmet Kitchen Island & Sub-Zero Suite'],
                    ['image_path' => '/assets/images/show-units/2br/2br_12.jpg', 'caption' => 'Double Marble Vanity & Backlit Mirror'],
                    ['image_path' => '/assets/images/show-units/2br/2br_13.jpg', 'caption' => 'Powder Room with Designer Fixtures'],
                ],
                'plans' => $prioritizePlan($all2brPlans, '2br-e'),
            ],
            [
                'slug' => '3br-a',
                'code' => 'UNIT 3BR-A',
                'tag' => 'SHOW UNIT · TYPE A',
                'title' => '3 Bedroom Executive Suite',
                'category' => '3 Bedroom',
                'zone_key' => 'Mid Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 25 – 42',
                'beds' => 3,
                'baths' => 3,
                'size' => '259 sqm',
                'facing' => 'North Facing • Thamrin & Monas',
                'price_num' => 19.8,
                'starting_price' => 'Rp 19.800.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/bedroom3-real.webp',
                'view_image' => '/assets/images/views/high-zone-north-thamrin.jpg',
                'view_label' => 'North Thamrin & Monas Panorama (Keyplan 06 / 3A)',
                'description' => 'Signature 3 Bedroom Show Unit (SGA 259 sqm) featuring grand executive salon, 10-seater formal dining, show kitchen island, dual master & junior suites with individual ensuites, walk-in wardrobe, and private lift direct foyer.',
                'specs' => $shared3brSpecs,
                'order' => 6,
                'is_featured' => true,
                'photos' => [
                    ['image_path' => '/assets/images/bedroom3-real.webp', 'caption' => '3BR Type A Signature Living Salon'],
                    ['image_path' => '/assets/images/show-units/3br/3br_01.jpg', 'caption' => 'Grand Executive Salon with Double-Frontage Glass'],
                    ['image_path' => '/assets/images/show-units/3br/3br_02.jpg', 'caption' => 'Open Concept 10-Seater Dining Space'],
                    ['image_path' => '/assets/images/show-units/3br/3br_03.jpg', 'caption' => 'Gourmet Marble Show Kitchen Island'],
                    ['image_path' => '/assets/images/show-units/3br/3br_04.jpg', 'caption' => 'Master Bedroom Suite Horizon Window'],
                    ['image_path' => '/assets/images/show-units/3br/3br_05.jpg', 'caption' => 'Master Ensuite with Freestanding Soak Tub'],
                    ['image_path' => '/assets/images/show-units/3br/3br_06.jpg', 'caption' => 'Second Bedroom Executive Suite'],
                    ['image_path' => '/assets/images/show-units/3br/3br_07.jpg', 'caption' => 'Third Bedroom / Deluxe Guest Suite'],
                    ['image_path' => '/assets/images/show-units/3br/3br_08.jpg', 'caption' => 'Private Elevator Direct Entry Foyer'],
                    ['image_path' => '/assets/images/show-units/3br/3br_09.jpg', 'caption' => 'Master Dressing Room & Bespoke Wardrobe'],
                    ['image_path' => '/assets/images/show-units/3br/3br_11.jpg', 'caption' => 'Wet Kitchen & Service Preparation Area'],
                    ['image_path' => '/assets/images/show-units/3br/3br_12.jpg', 'caption' => 'Deep Covered Sky Balcony with City View'],
                ],
                'plans' => $prioritizePlan($all3brPlans, '3br-a'),
            ],
            [
                'slug' => '3br-b',
                'code' => 'UNIT 3BR-B',
                'tag' => 'HIGH ZONE · TYPE B',
                'title' => '3 Bedroom Type B Sky Wing',
                'category' => '3 Bedroom',
                'zone_key' => 'High Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 28 – 58',
                'beds' => 3,
                'baths' => 4,
                'size' => '277 sqm',
                'facing' => 'South Facing • Sudirman & SCBD',
                'price_num' => 22.4,
                'starting_price' => 'Rp 22.400.000.000',
                'status' => 'Limited',
                'cover_image' => '/assets/images/show-units/3br/3br_01.jpg',
                'view_image' => '/assets/images/views/high-zone-south-scbd.jpg',
                'view_label' => 'South Sudirman & SCBD Skyline (Keyplan 07 / 3B)',
                'description' => 'Expansive High-Zone 3 Bedroom corner sky wing (SGA 277 sqm, Levels 28–58) complete with dry & wet kitchens, bespoke master dressing room, three full ensuite bedrooms, guest powder room, and wide south-facing sky balcony.',
                'specs' => $shared3brSpecs,
                'order' => 7,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/3br/3br_01.jpg', 'caption' => 'Grand Executive Salon with Double-Frontage Glass'],
                    ['image_path' => '/assets/images/show-units/3br/3br_06.jpg', 'caption' => 'Second Bedroom Executive Suite'],
                    ['image_path' => '/assets/images/show-units/3br/3br_07.jpg', 'caption' => 'Third Bedroom / Deluxe Guest Suite'],
                    ['image_path' => '/assets/images/show-units/3br/3br_09.jpg', 'caption' => 'Master Dressing Room & Bespoke Wardrobe'],
                    ['image_path' => '/assets/images/show-units/3br/3br_11.jpg', 'caption' => 'Wet Kitchen & Service Preparation Area'],
                    ['image_path' => '/assets/images/show-units/3br/3br_12.jpg', 'caption' => 'Deep Covered Sky Balcony with Sudirman View'],
                    ['image_path' => '/assets/images/show-units/3br/3br_15.jpg', 'caption' => 'Guest Powder Room with Marble Basin'],
                    ['image_path' => '/assets/images/show-units/3br/3br_19.jpg', 'caption' => 'Second Ensuite Marble Shower Suite'],
                ],
                'plans' => $prioritizePlan($all3brPlans, '3br-b'),
            ],
            [
                'slug' => '3br-c',
                'code' => 'UNIT 3BR-C',
                'tag' => 'TYPE C RESIDENCE',
                'title' => '3 Bedroom Type C Residence',
                'category' => '3 Bedroom',
                'zone_key' => 'Low Zone',
                'zone_label' => 'SUDIRMAN CBD • LEVEL 6 – 25',
                'beds' => 3,
                'baths' => 3,
                'size' => '256 sqm',
                'facing' => 'South Facing • Sudirman & Senopati',
                'price_num' => 19.5,
                'starting_price' => 'Rp 19.500.000.000',
                'status' => 'Available',
                'cover_image' => '/assets/images/show-units/3br/3br_02.jpg',
                'view_image' => '/assets/images/views/low-zone-south-scbd.jpg',
                'view_label' => 'South Sudirman & Senopati Horizon (Keyplan 07 / 3C)',
                'description' => 'Refined Low-to-Mid Zone 3 Bedroom family suite (SGA 256 sqm, Levels 6–25) featuring seamless living-dining pavilion, balcony, master suite with WIC & freestanding tub, two ensuite bedrooms, private lift lobby, and service zone.',
                'specs' => $shared3brSpecs,
                'order' => 8,
                'is_featured' => false,
                'photos' => [
                    ['image_path' => '/assets/images/show-units/3br/3br_02.jpg', 'caption' => 'Formal Dining Salon'],
                    ['image_path' => '/assets/images/show-units/3br/3br_03.jpg', 'caption' => 'Gourmet Marble Show Kitchen Island'],
                    ['image_path' => '/assets/images/show-units/3br/3br_04.jpg', 'caption' => 'Master Bedroom Suite'],
                    ['image_path' => '/assets/images/show-units/3br/3br_05.jpg', 'caption' => 'Master Ensuite with Freestanding Tub'],
                    ['image_path' => '/assets/images/show-units/3br/3br_10.jpg', 'caption' => 'Custom Oak Wardrobe & Dressing Passage'],
                    ['image_path' => '/assets/images/show-units/3br/3br_14.jpg', 'caption' => 'Junior Suite Bedroom with Park Outlook'],
                    ['image_path' => '/assets/images/show-units/3br/3br_18.jpg', 'caption' => 'Private Lift Foyer Arrival Lounge'],
                    ['image_path' => '/assets/images/show-units/3br/3br_21.jpg', 'caption' => 'Evening Residence Horizon Living Room'],
                ],
                'plans' => $prioritizePlan($all3brPlans, '3br-c'),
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
                'order' => 9,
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
                'order' => 10,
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
    }

    /**
     * Non-destructive unit seeder: adds missing residence unit types and
     * completes any missing gallery photos or floor plans by image_path
     * without overwriting existing units, settings, admin users, or leads.
     */
    public function run(): void
    {
        foreach (self::getUnitsCatalog() as $u) {
            $photos = $u['photos'];
            $plans = $u['plans'];
            unset($u['photos'], $u['plans']);

            $unit = UnitType::firstOrCreate(['slug' => $u['slug']], $u);

            foreach ($photos as $i => $p) {
                $unit->galleryPhotos()->firstOrCreate(
                    ['image_path' => $p['image_path']],
                    [
                        'caption' => $p['caption'],
                        'order' => $i + 1,
                    ]
                );
            }

            foreach ($plans as $i => $fp) {
                $unit->floorPlans()->firstOrCreate(
                    ['image_path' => $fp['image_path']],
                    [
                        'name' => $fp['name'],
                        'size' => $fp['size'],
                        'order' => $i + 1,
                    ]
                );
            }
        }
    }
}
