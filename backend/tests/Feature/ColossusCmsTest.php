<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ColossusDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ColossusCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ColossusDemoSeeder::class);
    }

    public function test_public_landing_renders_spa_with_seo_and_initial_cms(): void
    {
        $res = $this->get('/');

        $res->assertStatus(200)
            ->assertSee('Two Sudirman', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('window.__INITIAL_CMS__', false)
            ->assertSee('canonical', false);
    }

    public function test_public_api_landing_returns_full_colossus_structure(): void
    {
        $res = $this->getJson('/api/landing');

        $res->assertStatus(200)
            ->assertJsonStructure([
                'settings' => ['brandName', 'whatsappNumber', 'officePhone', 'officialEmail'],
                'seo' => ['title', 'description', 'robots', 'canonicalUrl', 'ogTitle', 'ogImage'],
                'sections' => ['hero', 'location', 'portfolio', 'sanctuary', 'advisory', 'banner_break', 'contact'],
                'heroSlides',
                'curatedListings',
                'unitDetails',
                'sanctuaryCards',
                'transitMilestones',
                'advisoryPillars',
                'developerPartners',
                'globalCredentials',
            ])
            ->assertJsonCount(3, 'heroSlides')
            ->assertJsonCount(6, 'curatedListings')
            ->assertJsonCount(4, 'sanctuaryCards')
            ->assertJsonCount(4, 'transitMilestones')
            ->assertJsonCount(4, 'advisoryPillars')
            ->assertJsonCount(3, 'developerPartners')
            ->assertJsonCount(5, 'globalCredentials');
    }

    public function test_public_enquiry_and_newsletter_endpoints_persist_records(): void
    {
        $enquiryRes = $this->postJson('/api/enquiry', [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'interest' => 'Buying · 3 Bedroom Residence',
            'preferred_schedule' => 'Sabtu 11:00 WIB',
        ]);

        $enquiryRes->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('leads', ['name' => 'Budi Santoso', 'status' => 'new']);

        $newsRes = $this->postJson('/api/newsletter', ['email' => 'Investor@Example.COM']);
        $newsRes->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'investor@example.com']);

        // Idempotent duplicate email handling
        $this->postJson('/api/newsletter', ['email' => 'investor@example.com'])->assertStatus(201);
        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }

    public function test_technical_seo_sitemap_and_robots_respond_correctly(): void
    {
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/residences/penthouse', false);

        $this->get('/residences/2br-a')
            ->assertStatus(200)
            ->assertSee('2 Bedroom Type A Residence', false)
            ->assertSee('window.__INITIAL_CMS__', false);

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Sitemap:', false);
    }

    public function test_admin_authentication_and_protected_cms_routes(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $loginRes = $this->post('/admin/login', [
            'email' => 'superadmin@admin.com',
            'password' => 'admin123',
        ]);
        $loginRes->assertRedirect('/admin');

        $routes = [
            '/admin',
            '/admin/hero',
            '/admin/units',
            '/admin/sanctuary',
            '/admin/advisory',
            '/admin/leads',
            '/admin/subscribers',
            '/admin/seo',
            '/admin/settings',
            '/admin/profile',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_admin_seo_update_reflects_on_landing_and_robots(): void
    {
        $admin = User::where('email', 'superadmin@admin.com')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/seo', [
                'seo_title' => 'Two Sudirman Jakarta VIP SEO Title',
                'seo_description' => 'Updated luxury portfolio description for search engines.',
                'seo_keywords' => 'two sudirman, luxury penthouse',
                'seo_author' => 'Two Sudirman Official',
                'seo_robots' => 'noindex, follow',
                'seo_canonical_url' => 'https://vip.twosudirman.co.id',
                'og_title' => 'Two Sudirman OG Title',
                'og_description' => 'Updated OG Desc',
                'og_image' => '/assets/images/hero-bg-real.webp',
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'google_analytics_id' => 'G-TEST999999',
                'schema_type' => 'ApartmentComplex',
                'schema_price_range' => 'Rp 15 M – Rp 60 M',
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Two Sudirman Jakarta VIP SEO Title', false)
            ->assertSee('G-TEST999999', false)
            ->assertSee('https://vip.twosudirman.co.id', false);

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Disallow: /', false)
            ->assertSee('Sitemap: https://vip.twosudirman.co.id/sitemap.xml', false);
    }

    public function test_admin_can_create_and_edit_unit_and_update_password(): void
    {
        $admin = User::where('email', 'superadmin@admin.com')->firstOrFail();

        $createRes = $this->actingAs($admin)->post('/admin/units', [
            'code' => 'UNIT TEST-PH',
            'tag' => 'NEW RELEASE',
            'title' => 'Sky Garden Test Residence',
            'category' => 'Penthouse',
            'zone_key' => 'Apex Zone',
            'zone_label' => 'LEVEL 68 SKY',
            'beds' => 4,
            'baths' => 4,
            'size' => '410 sqm',
            'facing' => 'South Horizon',
            'price_num' => 42.0,
            'starting_price' => 'Rp 42.000.000.000',
            'status' => 'Available',
        ]);
        $createRes->assertRedirect();
        $this->assertDatabaseHas('unit_types', ['code' => 'UNIT TEST-PH', 'beds' => 4]);

        $this->actingAs($admin)->post('/admin/profile', [
            'name' => 'Updated Super Admin',
            'email' => 'superadmin@admin.com',
            'current_password' => 'admin123',
            'new_password' => 'newpass123',
            'new_password_confirmation' => 'newpass123',
        ])->assertRedirect();

        $admin->refresh();
        $this->assertSame('Updated Super Admin', $admin->name);
        $this->assertTrue(Hash::check('newpass123', $admin->password));
    }
}
