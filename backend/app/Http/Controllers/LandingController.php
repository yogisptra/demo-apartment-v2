<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryPillar;
use App\Models\Consultant;
use App\Models\ContentSection;
use App\Models\DeveloperPartner;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Lead;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\TransitRoute;
use App\Models\UnitType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class LandingController extends Controller
{
    /**
     * Build complete CMS + SEO payload shared by SSR Blade and /api/landing.
     */
    public function buildLandingPayload(): array
    {
        $allSettings = SiteSetting::pluck('value', 'key')->toArray();

        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'id' => $slide->id,
                'index' => $slide->index_label,
                'label' => $slide->title,
                'kicker' => $slide->kicker,
                'description' => $slide->description,
                'ctaLabel' => $slide->cta_label,
                'ctaTarget' => $slide->cta_target,
                'image' => $slide->image_path,
                'position' => $slide->object_position ?: 'center center',
            ])
            ->values()
            ->toArray();

        $sections = ContentSection::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->keyBy('section_key')
            ->map(fn (ContentSection $sec) => [
                'eyebrow' => $sec->eyebrow,
                'title' => $sec->title,
                'italic_part' => $sec->italic_part,
                'subtitle' => $sec->subtitle,
                'cta_text' => $sec->cta_text,
                'image_path' => $sec->image_path,
                'payload' => $sec->payload,
            ])
            ->toArray();

        $units = UnitType::with(['photos', 'floorPlans'])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $curatedListings = [];
        $unitDetails = [];

        foreach ($units as $unit) {
            $curatedListings[] = [
                'id' => $unit->id,
                'slug' => $unit->slug,
                'unitSlug' => $unit->slug,
                'code' => $unit->code,
                'tag' => $unit->tag,
                'priceNum' => (float) $unit->price_num,
                'price' => $unit->starting_price,
                'title' => $unit->title,
                'category' => $unit->category,
                'zoneKey' => $unit->zone_key,
                'zoneLabel' => $unit->zone_label,
                'beds' => (int) $unit->beds,
                'baths' => (int) $unit->baths,
                'size' => $unit->size,
                'facing' => $unit->facing,
                'status' => $unit->status,
                'isFeatured' => (bool) $unit->is_featured,
                'image' => $unit->cover_image,
            ];

            $detail = [
                'slug' => $unit->slug,
                'code' => $unit->code,
                'title' => $unit->title,
                'size' => $unit->size,
                'startingPrice' => $unit->starting_price,
                'zoneLabel' => $unit->zone_label,
                'facing' => $unit->facing,
                'status' => $unit->status,
                'description' => $unit->description,
                'photos' => $unit->photos->map(fn ($p) => [
                    'src' => $p->image_path,
                    'label' => $p->caption ?: $unit->title,
                ])->values()->toArray(),
                'floorPlans' => $unit->floorPlans->map(fn ($fp) => [
                    'name' => $fp->name,
                    'size' => $fp->size,
                    'img' => $fp->image_path,
                ])->values()->toArray(),
                'view' => [
                    'src' => $unit->view_image ?: $unit->cover_image,
                    'label' => $unit->view_label ?: $unit->facing,
                ],
                'specs' => is_array($unit->specs) ? $unit->specs : [],
            ];

            $unitDetails[$unit->slug] = $detail;
        }

        $sanctuaryCards = Facility::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(fn (Facility $f) => [
                'id' => $f->slug,
                'db_id' => $f->id,
                'countLabel' => $f->count_label,
                'title' => $f->title,
                'desc' => $f->description,
                'image' => $f->image_path,
                'gallery' => is_array($f->gallery) ? $f->gallery : [],
            ])
            ->values()
            ->toArray();

        $transitMilestones = TransitRoute::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(fn (TransitRoute $r) => [
                'id' => $r->id,
                'mins' => $r->mins,
                'label' => $r->label,
                'url' => $r->map_url,
            ])
            ->values()
            ->toArray();

        $advisoryPillars = AdvisoryPillar::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(fn (AdvisoryPillar $p) => [
                'id' => 'pillar-' . $p->id,
                'icon' => $p->icon,
                'title' => $p->title,
                'desc' => $p->description,
            ])
            ->values()
            ->toArray();

        $developerPartners = DeveloperPartner::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(fn (DeveloperPartner $d) => [
                'id' => $d->id,
                'name' => $d->name,
                'role' => $d->role,
                'logo' => $d->logo_path,
                'darkLogo' => $d->dark_logo_path ?: $d->logo_path,
            ])
            ->values()
            ->toArray();

        $globalCredentials = Consultant::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(fn (Consultant $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'tag' => $c->role,
            ])
            ->values()
            ->toArray();

        return [
            'settings' => [
                'brandName' => $allSettings['brand_name'] ?? 'TWO SUDIRMAN',
                'whatsappNumber' => $allSettings['whatsapp_number'] ?? '6281111800372',
                'whatsappDisplay' => $allSettings['whatsapp_display'] ?? '+62 811 1180 0372',
                'officePhone' => $allSettings['office_phone'] ?? '+62 21 5084 7138',
                'officialEmail' => $allSettings['official_email'] ?? 'inquiries@twosudirman.co.id',
                'officeAddress' => $allSettings['office_address'] ?? 'Jl. Jend. Sudirman Kav. 2, Jakarta Pusat 10220, Indonesia',
                'viewingHours' => $allSettings['viewing_hours'] ?? 'Senin – Minggu · 09:00 – 19:00 WIB (Private Appointment)',
                'copyrightText' => $allSettings['copyright_text'] ?? '© 2026 Two Sudirman Private Portfolio. All rights reserved.',
                'developerCredits' => $allSettings['developer_credits'] ?? 'Developed by Mitsubishi Estate · Taspen Properti · Benhil Property',
                'footerInsightsTitle' => $allSettings['footer_insights_title'] ?? 'Market Insights, Delivered',
                'footerInsightsDesc' => $allSettings['footer_insights_desc'] ?? 'Curated updates on Two Sudirman Jakarta CBD availability, private viewing openings, and exclusive pre-market releases.',
                'navLocationLabel' => $allSettings['nav_location_label'] ?? 'LOCATION',
                'navLocationUrl' => $allSettings['nav_location_url'] ?? '#page-2',
                'navConceptLabel' => $allSettings['nav_concept_label'] ?? 'CONCEPT',
                'navConceptUrl' => $allSettings['nav_concept_url'] ?? '#page-4',
                'navUnitsLabel' => $allSettings['nav_units_label'] ?? 'UNITS',
                'navUnitsUrl' => $allSettings['nav_units_url'] ?? '#page-3',
                'bookLinkUrl' => $allSettings['book_link_url'] ?? '#page-6',
            ],
            'seo' => [
                'title' => $allSettings['seo_title'] ?? 'Two Sudirman — Private Residences & Luxury Portfolio Jakarta CBD',
                'description' => $allSettings['seo_description'] ?? '',
                'keywords' => $allSettings['seo_keywords'] ?? '',
                'author' => $allSettings['seo_author'] ?? 'Two Sudirman Private Portfolio',
                'robots' => $allSettings['seo_robots'] ?? 'index, follow',
                'canonicalUrl' => $allSettings['seo_canonical_url'] ?? url('/'),
                'ogTitle' => $allSettings['og_title'] ?? ($allSettings['seo_title'] ?? 'Two Sudirman'),
                'ogDescription' => $allSettings['og_description'] ?? ($allSettings['seo_description'] ?? ''),
                'ogImage' => $allSettings['og_image'] ?? '/assets/images/hero-bg-real.webp',
                'ogType' => $allSettings['og_type'] ?? 'website',
                'twitterCard' => $allSettings['twitter_card'] ?? 'summary_large_image',
                'googleSiteVerification' => $allSettings['google_site_verification'] ?? '',
                'googleAnalyticsId' => $allSettings['google_analytics_id'] ?? '',
                'gtmId' => $allSettings['gtm_id'] ?? '',
                'metaPixelId' => $allSettings['meta_pixel_id'] ?? '',
                'schemaType' => $allSettings['schema_type'] ?? 'ApartmentComplex',
                'schemaPriceRange' => $allSettings['schema_price_range'] ?? 'Rp 14.5 M – Rp 58 M',
            ],
            'sections' => $sections,
            'heroSlides' => $heroSlides,
            'curatedListings' => $curatedListings,
            'unitDetails' => $unitDetails,
            'sanctuaryCards' => $sanctuaryCards,
            'transitMilestones' => $transitMilestones,
            'advisoryPillars' => $advisoryPillars,
            'developerPartners' => $developerPartners,
            'globalCredentials' => $globalCredentials,
        ];
    }

    /**
     * Serve the React SPA wrapped in Laravel Blade with injected SEO & initial CMS JSON.
     */
    public function index(?string $slug = null)
    {
        $payload = $this->buildLandingPayload();
        $seo = $payload['seo'];
        $settings = $payload['settings'];

        if ($slug) {
            $unit = UnitType::where('slug', $slug)->where('is_active', true)->first();
            if ($unit) {
                $unitTitle = "{$unit->title} ({$unit->size}) — {$settings['brandName']}";
                $unitDesc = $unit->description ?: "{$unit->title} · {$unit->starting_price} · {$unit->zone_label}";
                $seo['title'] = $unitTitle;
                $seo['ogTitle'] = $unitTitle;
                $seo['description'] = $unitDesc;
                $seo['ogDescription'] = $unitDesc;
                $seo['ogImage'] = $unit->cover_image ?: $seo['ogImage'];
                $seo['canonicalUrl'] = rtrim($seo['canonicalUrl'] ?: url('/'), '/') . '/residences/' . $unit->slug;
            }
        }

        $spaCss = [];
        $spaJs = [];

        $manifestPath = public_path('spa/.vite/manifest.json');
        if (File::exists($manifestPath)) {
            $manifest = json_decode(File::get($manifestPath), true);
            $entry = $manifest['index.html'] ?? reset($manifest);
            if (is_array($entry)) {
                if (!empty($entry['css']) && is_array($entry['css'])) {
                    foreach ($entry['css'] as $cssFile) {
                        $spaCss[] = '/spa/' . ltrim($cssFile, '/');
                    }
                }
                if (!empty($entry['file'])) {
                    $spaJs[] = '/spa/' . ltrim($entry['file'], '/');
                }
            }
        }

        // JSON-LD structured data for search engines
        $canonical = rtrim($seo['canonicalUrl'] ?: url('/'), '/');
        $ogImageFull = str_starts_with($seo['ogImage'], 'http')
            ? $seo['ogImage']
            : $canonical . '/' . ltrim($seo['ogImage'], '/');

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => $seo['schemaType'] ?: 'ApartmentComplex',
            'name' => $settings['brandName'],
            'description' => $seo['description'],
            'url' => $canonical,
            'image' => $ogImageFull,
            'telephone' => $settings['officePhone'],
            'email' => $settings['officialEmail'],
            'priceRange' => $seo['schemaPriceRange'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Jend. Sudirman Kav. 2',
                'addressLocality' => 'Jakarta Pusat',
                'postalCode' => '10220',
                'addressCountry' => 'ID',
            ],
        ];

        return view('spa', compact('payload', 'seo', 'settings', 'spaCss', 'spaJs', 'jsonLd', 'ogImageFull'));
    }

    /**
     * Public JSON API endpoint for standalone React deployments (e.g. Vercel + API).
     */
    public function apiLanding(): JsonResponse
    {
        return response()->json($this->buildLandingPayload());
    }

    /**
     * Store private viewing / enquiry lead from React frontend.
     */
    public function storeEnquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'interest' => ['nullable', 'string', 'max:120'],
            'preferred_schedule' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $lead = Lead::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'interest' => $validated['interest'] ?? '2 Bedroom',
            'preferred_schedule' => $validated['preferred_schedule'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'new',
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Permintaan private consultation Anda telah tercatat. Tim Advisory akan menghubungi Anda segera.',
            'lead_id' => $lead->id,
        ], 201);
    }

    /**
     * Store newsletter subscriber email from Footer.
     */
    public function storeNewsletter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        $email = strtolower(trim($validated['email']));
        NewsletterSubscriber::firstOrCreate(['email' => $email]);

        return response()->json([
            'ok' => true,
            'message' => 'Terima kasih. Email Anda telah terdaftar untuk menerima market insights & private pre-market updates.',
        ], 201);
    }

    /**
     * Dynamic XML Sitemap reflecting live residences and SEO canonical settings.
     */
    public function sitemap(): Response
    {
        $canonical = rtrim(SiteSetting::getValue('seo_canonical_url', url('/')) ?: url('/'), '/');
        $units = UnitType::where('is_active', true)->orderBy('order')->get(['slug', 'updated_at']);
        $nowIso = now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $xml .= "  <url>\n";
        $xml .= "    <loc>" . e($canonical . '/') . "</loc>\n";
        $xml .= "    <lastmod>{$nowIso}</lastmod>\n";
        $xml .= "    <changefreq>weekly</changefreq>\n";
        $xml .= "    <priority>1.0</priority>\n";
        $xml .= "  </url>\n";

        foreach (['#properties', '#lifestyle', '#advisory', '#contact'] as $sectionAnchor) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . e($canonical . '/' . $sectionAnchor) . "</loc>\n";
            $xml .= "    <lastmod>{$nowIso}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($units as $unit) {
            $unitUpdated = $unit->updated_at ? $unit->updated_at->toAtomString() : $nowIso;
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . e($canonical . '/residences/' . $unit->slug) . "</loc>\n";
            $xml .= "    <lastmod>{$unitUpdated}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Dynamic robots.txt honoring CMS SEO indexing preference.
     */
    public function robots(): Response
    {
        $canonical = rtrim(SiteSetting::getValue('seo_canonical_url', url('/')) ?: url('/'), '/');
        $robotsDirective = strtolower(SiteSetting::getValue('seo_robots', 'index, follow') ?? 'index, follow');

        $lines = [
            'User-agent: *',
        ];

        if (str_contains($robotsDirective, 'noindex')) {
            $lines[] = 'Disallow: /';
        } else {
            $lines[] = 'Allow: /';
            $lines[] = 'Disallow: /admin';
            $lines[] = 'Disallow: /admin/*';
            $lines[] = 'Disallow: /api/*';
        }

        $lines[] = '';
        $lines[] = 'Sitemap: ' . $canonical . '/sitemap.xml';

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
