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
        // Uses shared catalog from ResidenceUnitsSeeder (2BR Types A-E, 3BR Types A-C, 4BR, Penthouse)
        foreach (ResidenceUnitsSeeder::getUnitsCatalog() as $u) {
            $photos = $u['photos'];
            $plans = $u['plans'];
            unset($u['photos'], $u['plans']);

            $unit = UnitType::updateOrCreate(['slug' => $u['slug']], $u);

            $hasCustomPhotos = $unit->galleryPhotos()
                ->where('image_path', 'like', '/storage/%')
                ->exists();
            if (! $hasCustomPhotos) {
                $unit->galleryPhotos()->delete();
                foreach ($photos as $i => $p) {
                    $unit->galleryPhotos()->create([
                        'image_path' => $p['image_path'],
                        'caption' => $p['caption'],
                        'order' => $i + 1,
                    ]);
                }
            }

            $hasCustomPlans = $unit->floorPlans()
                ->where('image_path', 'like', '/storage/%')
                ->exists();
            if (! $hasCustomPlans) {
                $unit->floorPlans()->delete();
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
