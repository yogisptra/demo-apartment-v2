<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryPillar;
use App\Models\Consultant;
use App\Models\ContentSection;
use App\Models\DeveloperPartner;
use App\Models\Facility;
use App\Models\FloorPlan;
use App\Models\HeroSlide;
use App\Models\Lead;
use App\Models\NewsletterSubscriber;
use App\Models\ShowUnitPhoto;
use App\Models\SiteSetting;
use App\Models\TransitRoute;
use App\Models\UnitType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private function storeUploadedImage(?object $file, string $folder = 'uploads'): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }
        $path = $file->store($folder, 'public');
        return '/storage/' . ltrim($path, '/');
    }

    /* =====================================================
       AUTHENTICATION
       ===================================================== */

    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /* =====================================================
       DASHBOARD OVERVIEW
       ===================================================== */

    public function dashboard()
    {
        $stats = [
            'totalLeads' => Lead::count(),
            'newLeads' => Lead::where('status', 'new')->count(),
            'scheduledLeads' => Lead::where('status', 'scheduled')->count(),
            'closedLeads' => Lead::where('status', 'closed')->count(),
            'activeUnits' => UnitType::where('is_active', true)->count(),
            'heroSlides' => HeroSlide::where('is_active', true)->count(),
            'sanctuaryCount' => Facility::where('is_active', true)->count(),
            'subscribers' => NewsletterSubscriber::count(),
        ];

        $recentLeads = Lead::latest()->take(6)->get();
        $seoSettings = SiteSetting::where('group', 'seo')->pluck('value', 'key');

        $seoChecks = [
            !empty($seoSettings['seo_title']),
            !empty($seoSettings['seo_description']),
            !empty($seoSettings['og_image']),
            !empty($seoSettings['seo_canonical_url']),
            !empty($seoSettings['seo_keywords']),
        ];
        $seoCompleteness = (int) round((count(array_filter($seoChecks)) / count($seoChecks)) * 100);

        return view('admin.dashboard', compact('stats', 'recentLeads', 'seoCompleteness', 'seoSettings'));
    }

    /* =====================================================
       HERO & 3-SLIDE BUILDING SHOWCASE + BANNER
       ===================================================== */

    public function hero()
    {
        $heroSection = ContentSection::where('section_key', 'hero')->first();
        $bannerSection = ContentSection::where('section_key', 'banner_break')->first();
        $slides = HeroSlide::orderBy('order')->get();

        return view('admin.hero', compact('heroSection', 'bannerSection', 'slides'));
    }

    public function updateHeroCopy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'italic_part' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:120'],
        ]);

        ContentSection::updateOrCreate(['section_key' => 'hero'], $data);
        return back()->with('success', 'Konten teks Hero berhasil diperbarui.');
    }

    public function updateBannerCopy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:150'],
            'italic_part' => ['nullable', 'string', 'max:150'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($uploaded = $this->storeUploadedImage($request->file('image_file'), 'banners')) {
            $data['image_path'] = $uploaded;
        }
        unset($data['image_file']);

        ContentSection::updateOrCreate(['section_key' => 'banner_break'], $data);
        return back()->with('success', 'Skyline Interstitial Banner berhasil diperbarui.');
    }

    public function storeHeroSlide(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'index_label' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:160'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_target' => ['nullable', 'string', 'max:160'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'object_position' => ['nullable', 'string', 'max:60'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $imagePath = $this->storeUploadedImage($request->file('image_file'), 'hero') ?: ($data['image_path'] ?? '/assets/images/hero-bg-real.webp');

        HeroSlide::create([
            'index_label' => $data['index_label'],
            'title' => $data['title'],
            'kicker' => $data['kicker'] ?? null,
            'description' => $data['description'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'cta_target' => $data['cta_target'] ?? null,
            'image_path' => $imagePath,
            'object_position' => $data['object_position'] ?: 'center center',
            'order' => $data['order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Slide Hero baru berhasil ditambahkan.');
    }

    public function updateHeroSlide(Request $request, int $id): RedirectResponse
    {
        $slide = HeroSlide::findOrFail($id);
        $data = $request->validate([
            'index_label' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:160'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_target' => ['nullable', 'string', 'max:160'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'object_position' => ['nullable', 'string', 'max:60'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $uploaded = $this->storeUploadedImage($request->file('image_file'), 'hero');
        $slide->update([
            'index_label' => $data['index_label'],
            'title' => $data['title'],
            'kicker' => $data['kicker'] ?? null,
            'description' => $data['description'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'cta_target' => $data['cta_target'] ?? null,
            'image_path' => $uploaded ?: ($data['image_path'] ?: $slide->image_path),
            'object_position' => $data['object_position'] ?: 'center center',
            'order' => $data['order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Slide {$slide->index_label} berhasil diperbarui.");
    }

    public function destroyHeroSlide(int $id): RedirectResponse
    {
        HeroSlide::findOrFail($id)->delete();
        return back()->with('success', 'Slide Hero berhasil dihapus.');
    }

    /* =====================================================
       RESIDENCE UNITS / CURATED LISTINGS + GALLERY + FLOORPLANS
       ===================================================== */

    public function units(Request $request)
    {
        $portfolioSection = ContentSection::where('section_key', 'portfolio')->first();
        $category = $request->get('category');
        $search = $request->get('q');

        $query = UnitType::withCount(['photos', 'floorPlans'])->orderBy('order');

        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('zone_label', 'like', "%{$search}%");
            });
        }

        $units = $query->paginate(8)->withQueryString();
        return view('admin.units', compact('units', 'portfolioSection', 'category', 'search'));
    }

    public function updatePortfolioCopy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'italic_part' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'cta_text' => ['nullable', 'string', 'max:120'],
        ]);

        ContentSection::updateOrCreate(['section_key' => 'portfolio'], $data);
        return back()->with('success', 'Header section Featured Residences berhasil diperbarui.');
    }

    public function storeUnit(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'tag' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:60'],
            'zone_key' => ['required', 'string', 'max:60'],
            'zone_label' => ['required', 'string', 'max:120'],
            'beds' => ['required', 'integer', 'min:1'],
            'baths' => ['required', 'integer', 'min:1'],
            'size' => ['required', 'string', 'max:60'],
            'facing' => ['nullable', 'string', 'max:150'],
            'price_num' => ['required', 'numeric', 'min:0'],
            'starting_price' => ['required', 'string', 'max:80'],
            'status' => ['required', 'string', 'max:40'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'cover_file' => ['nullable', 'image', 'max:4096'],
            'description' => ['nullable', 'string', 'max:2000'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug(($data['slug'] ?? '') ?: $data['code']);
        if (UnitType::where('slug', $slug)->exists()) {
            $slug .= '-' . substr(uniqid(), -4);
        }

        $coverPath = $this->storeUploadedImage($request->file('cover_file'), 'units')
            ?: (($data['cover_image'] ?? '') ?: '/assets/images/show-units/2br/2br_01.jpg');

        $unit = UnitType::create([
            'slug' => $slug,
            'code' => $data['code'],
            'tag' => ($data['tag'] ?? '') ?: 'EXCLUSIVE',
            'title' => $data['title'],
            'category' => $data['category'],
            'zone_key' => $data['zone_key'],
            'zone_label' => $data['zone_label'],
            'beds' => $data['beds'],
            'baths' => $data['baths'],
            'size' => $data['size'],
            'facing' => ($data['facing'] ?? '') ?: 'Sudirman Skyline',
            'price_num' => $data['price_num'],
            'starting_price' => $data['starting_price'],
            'status' => $data['status'],
            'cover_image' => $coverPath,
            'view_image' => $coverPath,
            'view_label' => ($data['facing'] ?? '') ?: 'Sudirman Skyline View',
            'description' => $data['description'] ?? '',
            'specs' => [
                ['label' => 'Private Lift', 'val' => 'Double Private High-Speed Elevators'],
                ['label' => 'Ceiling Height', 'val' => '3.2 meters clear floor-to-ceiling'],
            ],
            'order' => $data['order'] ?? (UnitType::max('order') + 1),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => true,
        ]);

        return redirect()->route('admin.units.edit', $unit->id)->with('success', 'Unit baru berhasil dibuat. Anda dapat menambahkan galeri & floor plan.');
    }

    public function editUnit(int $id)
    {
        $unit = UnitType::with(['photos', 'floorPlans'])->findOrFail($id);
        return view('admin.unit-edit', compact('unit'));
    }

    public function updateUnit(Request $request, int $id): RedirectResponse
    {
        $unit = UnitType::findOrFail($id);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'tag' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:60'],
            'zone_key' => ['required', 'string', 'max:60'],
            'zone_label' => ['required', 'string', 'max:120'],
            'beds' => ['required', 'integer', 'min:1'],
            'baths' => ['required', 'integer', 'min:1'],
            'size' => ['required', 'string', 'max:60'],
            'facing' => ['nullable', 'string', 'max:150'],
            'price_num' => ['required', 'numeric', 'min:0'],
            'starting_price' => ['required', 'string', 'max:80'],
            'status' => ['required', 'string', 'max:40'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'cover_file' => ['nullable', 'image', 'max:4096'],
            'view_image' => ['nullable', 'string', 'max:255'],
            'view_file' => ['nullable', 'image', 'max:4096'],
            'view_label' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2500'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $coverPath = $this->storeUploadedImage($request->file('cover_file'), 'units')
            ?: ($data['cover_image'] ?: $unit->cover_image);
        $viewPath = $this->storeUploadedImage($request->file('view_file'), 'views')
            ?: ($data['view_image'] ?: $unit->view_image);

        // Parse dynamic architectural specs arrays
        $specLabels = $request->input('spec_labels', []);
        $specVals = $request->input('spec_vals', []);
        $specs = [];
        foreach ($specLabels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            $cleanVal = trim((string) ($specVals[$idx] ?? ''));
            if ($cleanLabel !== '' && $cleanVal !== '') {
                $specs[] = ['label' => $cleanLabel, 'val' => $cleanVal];
            }
        }

        $unit->update([
            'code' => $data['code'],
            'tag' => $data['tag'] ?: 'EXCLUSIVE',
            'title' => $data['title'],
            'category' => $data['category'],
            'zone_key' => $data['zone_key'],
            'zone_label' => $data['zone_label'],
            'beds' => $data['beds'],
            'baths' => $data['baths'],
            'size' => $data['size'],
            'facing' => $data['facing'] ?? $unit->facing,
            'price_num' => $data['price_num'],
            'starting_price' => $data['starting_price'],
            'status' => $data['status'],
            'cover_image' => $coverPath,
            'view_image' => $viewPath,
            'view_label' => $data['view_label'] ?? $unit->view_label,
            'description' => $data['description'] ?? '',
            'specs' => $specs,
            'order' => $data['order'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Unit {$unit->title} berhasil disimpan.");
    }

    public function toggleUnitFeatured(int $id): RedirectResponse
    {
        $unit = UnitType::findOrFail($id);
        $unit->update(['is_featured' => !$unit->is_featured]);
        $stateLabel = $unit->is_featured ? 'ditampilkan di 4 Featured Utama' : 'dihapus dari 4 Featured Utama';
        return back()->with('success', "{$unit->title} {$stateLabel}.");
    }

    public function destroyUnit(int $id): RedirectResponse
    {
        UnitType::findOrFail($id)->delete();
        return redirect()->route('admin.units')->with('success', 'Unit berhasil dihapus.');
    }

    public function storeUnitPhoto(Request $request, int $id): RedirectResponse
    {
        $unit = UnitType::findOrFail($id);
        $request->validate([
            'caption' => ['nullable', 'string', 'max:160'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $path = $this->storeUploadedImage($request->file('image_file'), 'unit-photos')
            ?: $request->input('image_path');

        if (!$path) {
            return back()->withErrors(['image_file' => 'Upload file gambar atau isi path URL gambar.']);
        }

        ShowUnitPhoto::create([
            'unit_type_id' => $unit->id,
            'image_path' => $path,
            'caption' => $request->input('caption') ?: $unit->title,
            'order' => $unit->photos()->max('order') + 1,
        ]);

        return back()->with('success', 'Foto galeri unit ditambahkan.');
    }

    public function destroyUnitPhoto(int $photoId): RedirectResponse
    {
        ShowUnitPhoto::findOrFail($photoId)->delete();
        return back()->with('success', 'Foto galeri unit dihapus.');
    }

    public function storeFloorPlan(Request $request, int $id): RedirectResponse
    {
        $unit = UnitType::findOrFail($id);
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'size' => ['nullable', 'string', 'max:60'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $path = $this->storeUploadedImage($request->file('image_file'), 'floorplans')
            ?: $request->input('image_path');

        if (!$path) {
            return back()->withErrors(['image_file' => 'Upload file floor plan atau isi path gambar.']);
        }

        FloorPlan::create([
            'unit_type_id' => $unit->id,
            'name' => $request->input('name'),
            'size' => $request->input('size') ?: $unit->size,
            'image_path' => $path,
            'order' => $unit->floorPlans()->max('order') + 1,
        ]);

        return back()->with('success', 'Floor plan ditambahkan.');
    }

    public function destroyFloorPlan(int $fpId): RedirectResponse
    {
        FloorPlan::findOrFail($fpId)->delete();
        return back()->with('success', 'Floor plan dihapus.');
    }

    /* =====================================================
       SANCTUARY FACILITIES & TRANSIT ACCESSIBILITY
       ===================================================== */

    public function sanctuary()
    {
        $sanctuarySection = ContentSection::where('section_key', 'sanctuary')->first();
        $locationSection = ContentSection::where('section_key', 'location')->first();
        $facilities = Facility::orderBy('order')->paginate(6, ['*'], 'facilities_page');
        $transits = TransitRoute::orderBy('order')->paginate(8, ['*'], 'transit_page');

        return view('admin.sanctuary', compact('sanctuarySection', 'locationSection', 'facilities', 'transits'));
    }

    public function updateLocationSection(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'italic_part' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($uploaded = $this->storeUploadedImage($request->file('image_file'), 'location')) {
            $data['image_path'] = $uploaded;
        }
        unset($data['image_file']);

        ContentSection::updateOrCreate(['section_key' => 'location'], $data);
        return back()->with('success', 'Konten & visual section Location & Connectivity berhasil diperbarui.');
    }

    public function updateSanctuaryCopy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'italic_part' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:600'],
        ]);

        ContentSection::updateOrCreate(['section_key' => 'sanctuary'], $data);
        return back()->with('success', 'Copy header Sanctuary & Facilities diperbarui.');
    }

    public function storeFacility(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'count_label' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $this->storeUploadedImage($request->file('image_file'), 'facilities')
            ?: (($data['image_path'] ?? '') ?: '/assets/images/facilities/club-lounge.jpg');

        Facility::create([
            'slug' => Str::slug($data['title']) . '-' . substr(uniqid(), -3),
            'count_label' => $data['count_label'],
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'image_path' => $imagePath,
            'gallery' => [['src' => $imagePath, 'label' => $data['title']]],
            'order' => $data['order'] ?? (Facility::max('order') + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Kartu Sanctuary berhasil ditambahkan.');
    }

    public function updateFacility(Request $request, int $id): RedirectResponse
    {
        $facility = Facility::findOrFail($id);
        $data = $request->validate([
            'count_label' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $imagePath = $this->storeUploadedImage($request->file('image_file'), 'facilities')
            ?: ($data['image_path'] ?: $facility->image_path);

        $facility->update([
            'count_label' => $data['count_label'],
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'image_path' => $imagePath,
            'order' => $data['order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kartu {$facility->title} berhasil diperbarui.");
    }

    public function destroyFacility(int $id): RedirectResponse
    {
        Facility::findOrFail($id)->delete();
        return back()->with('success', 'Kartu Sanctuary berhasil dihapus.');
    }

    public function storeTransit(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mins' => ['required', 'string', 'max:40'],
            'label' => ['required', 'string', 'max:150'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        TransitRoute::create([
            'mins' => $data['mins'],
            'label' => $data['label'],
            'map_url' => ($data['map_url'] ?? '') ?: 'https://maps.google.com/?q=Two+Sudirman+Jakarta',
            'order' => $data['order'] ?? (TransitRoute::max('order') + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Milestone Transit Accessibility ditambahkan.');
    }

    public function updateTransit(Request $request, int $id): RedirectResponse
    {
        $route = TransitRoute::findOrFail($id);
        $data = $request->validate([
            'mins' => ['required', 'string', 'max:40'],
            'label' => ['required', 'string', 'max:150'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $route->update([
            'mins' => $data['mins'],
            'label' => $data['label'],
            'map_url' => $data['map_url'] ?: $route->map_url,
            'order' => $data['order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Milestone Transit diperbarui.');
    }

    public function destroyTransit(int $id): RedirectResponse
    {
        TransitRoute::findOrFail($id)->delete();
        return back()->with('success', 'Milestone Transit dihapus.');
    }

    /* =====================================================
       PERSONAL ADVISORY, DEVELOPERS & GLOBAL CONSORTIUM
       ===================================================== */

    public function advisory()
    {
        $advisorySection = ContentSection::where('section_key', 'advisory')->first();
        $contactSection = ContentSection::where('section_key', 'contact')->first();
        $pillars = AdvisoryPillar::orderBy('order')->get();
        $partners = DeveloperPartner::orderBy('order')->get();
        $consultants = Consultant::orderBy('order')->get();

        return view('admin.advisory', compact('advisorySection', 'contactSection', 'pillars', 'partners', 'consultants'));
    }

    public function updateAdvisoryCopy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'italic_part' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:800'],
            'cta_text' => ['nullable', 'string', 'max:120'],
        ]);

        ContentSection::updateOrCreate(['section_key' => 'advisory'], $data);
        return back()->with('success', 'Konten Advisory section diperbarui.');
    }

    public function storePillar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'icon' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        AdvisoryPillar::create([
            'icon' => $data['icon'],
            'title' => $data['title'],
            'description' => $data['description'],
            'order' => $data['order'] ?? (AdvisoryPillar::max('order') + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Pilar Advisory ditambahkan.');
    }

    public function updatePillar(Request $request, int $id): RedirectResponse
    {
        $pillar = AdvisoryPillar::findOrFail($id);
        $data = $request->validate([
            'icon' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $pillar->update([
            ...$data,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pilar Advisory diperbarui.');
    }

    public function destroyPillar(int $id): RedirectResponse
    {
        AdvisoryPillar::findOrFail($id)->delete();
        return back()->with('success', 'Pilar Advisory dihapus.');
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'logo_file' => ['nullable', 'file', 'max:2048'],
            'dark_logo_path' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $logo = $this->storeUploadedImage($request->file('logo_file'), 'partners')
            ?: (($data['logo_path'] ?? '') ?: '/assets/images/logo-mitsubishi-clean.svg');

        DeveloperPartner::create([
            'name' => $data['name'],
            'role' => ($data['role'] ?? '') ?: 'Joint Venture Partner',
            'logo_path' => $logo,
            'dark_logo_path' => ($data['dark_logo_path'] ?? '') ?: $logo,
            'order' => $data['order'] ?? (DeveloperPartner::max('order') + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Joint Venture Developer ditambahkan.');
    }

    public function destroyPartner(int $id): RedirectResponse
    {
        DeveloperPartner::findOrFail($id)->delete();
        return back()->with('success', 'Developer Partner dihapus.');
    }

    public function storeConsultant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        Consultant::create([
            'name' => $data['name'],
            'role' => $data['role'],
            'order' => $data['order'] ?? (Consultant::max('order') + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Global Design Consortium item ditambahkan.');
    }

    public function updateConsultant(Request $request, int $id): RedirectResponse
    {
        $c = Consultant::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $c->update([...$data, 'is_active' => $request->boolean('is_active')]);
        return back()->with('success', 'Global Design Consortium diperbarui.');
    }

    public function destroyConsultant(int $id): RedirectResponse
    {
        Consultant::findOrFail($id)->delete();
        return back()->with('success', 'Consortium item dihapus.');
    }

    /* =====================================================
       LEADS & NEWSLETTER SUBSCRIBERS CRM
       ===================================================== */

    public function leads(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('q');

        $query = Lead::latest();
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('interest', 'like', "%{$search}%");
            });
        }

        $leads = $query->paginate(10)->withQueryString();
        return view('admin.leads', compact('leads', 'status', 'search'));
    }

    public function updateLead(Request $request, int $id): RedirectResponse
    {
        $lead = Lead::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,scheduled,closed,cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead->update($data);
        return back()->with('success', "Status lead {$lead->name} diperbarui.");
    }

    public function destroyLead(int $id): RedirectResponse
    {
        Lead::findOrFail($id)->delete();
        return back()->with('success', 'Data lead dihapus.');
    }

    public function exportLeadsCsv(): StreamedResponse
    {
        $leads = Lead::latest()->get();
        return response()->streamDownload(function () use ($leads) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Interest', 'Preferred Schedule', 'Status', 'Notes', 'Created At']);
            foreach ($leads as $l) {
                fputcsv($out, [$l->id, $l->name, $l->phone, $l->email, $l->interest, $l->preferred_schedule, $l->status, $l->notes, $l->created_at]);
            }
            fclose($out);
        }, 'two-sudirman-leads-' . date('Y-m-d') . '.csv');
    }

    public function subscribers(Request $request)
    {
        $search = $request->get('q');
        $query = NewsletterSubscriber::latest();
        if ($search) {
            $query->where('email', 'like', "%{$search}%");
        }
        $subscribers = $query->paginate(12)->withQueryString();
        return view('admin.subscribers', compact('subscribers', 'search'));
    }

    public function destroySubscriber(int $id): RedirectResponse
    {
        NewsletterSubscriber::findOrFail($id)->delete();
        return back()->with('success', 'Subscriber dihapus.');
    }

    public function exportSubscribersCsv(): StreamedResponse
    {
        $rows = NewsletterSubscriber::latest()->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Email', 'Subscribed At']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->id, $row->email, $row->created_at]);
            }
            fclose($out);
        }, 'two-sudirman-subscribers-' . date('Y-m-d') . '.csv');
    }

    /* =====================================================
       DEDICATED SEO SETTINGS MANAGER
       ===================================================== */

    public function seo()
    {
        $seo = SiteSetting::where('group', 'seo')->pluck('value', 'key')->toArray();
        return view('admin.seo', compact('seo'));
    }

    public function updateSeo(Request $request): RedirectResponse
    {
        $keys = [
            'seo_title',
            'seo_description',
            'seo_keywords',
            'seo_author',
            'seo_robots',
            'seo_canonical_url',
            'og_title',
            'og_description',
            'og_image',
            'og_type',
            'twitter_card',
            'google_site_verification',
            'google_analytics_id',
            'gtm_id',
            'meta_pixel_id',
            'schema_type',
            'schema_price_range',
        ];

        $validated = $request->validate([
            'seo_title' => ['required', 'string', 'max:160'],
            'seo_description' => ['required', 'string', 'max:320'],
            'seo_keywords' => ['nullable', 'string', 'max:500'],
            'seo_author' => ['nullable', 'string', 'max:120'],
            'seo_robots' => ['required', 'string', 'max:60'],
            'seo_canonical_url' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:160'],
            'og_description' => ['nullable', 'string', 'max:320'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'og_type' => ['nullable', 'string', 'max:40'],
            'twitter_card' => ['nullable', 'string', 'max:40'],
            'google_site_verification' => ['nullable', 'string', 'max:160'],
            'google_analytics_id' => ['nullable', 'string', 'max:60'],
            'gtm_id' => ['nullable', 'string', 'max:60'],
            'meta_pixel_id' => ['nullable', 'string', 'max:60'],
            'schema_type' => ['nullable', 'string', 'max:80'],
            'schema_price_range' => ['nullable', 'string', 'max:80'],
        ]);

        if ($uploadedOg = $this->storeUploadedImage($request->file('og_image_file'), 'seo')) {
            $validated['og_image'] = $uploadedOg;
        }

        foreach ($keys as $key) {
            SiteSetting::setValue($key, (string) ($validated[$key] ?? ''), 'seo');
        }

        return back()->with('success', 'Pengaturan SEO, Open Graph, Tracking & Schema.org berhasil disimpan dan langsung aktif di landing page serta sitemap.xml.');
    }

    /* =====================================================
       SITE, CONTACT & FOOTER SETTINGS
       ===================================================== */

    public function settings()
    {
        $settings = SiteSetting::whereIn('group', ['contact', 'general'])->pluck('value', 'key')->toArray();
        $contactSection = ContentSection::where('section_key', 'contact')->first();
        return view('admin.settings', compact('settings', 'contactSection'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $contactKeys = [
            'brand_name',
            'whatsapp_number',
            'whatsapp_display',
            'office_phone',
            'official_email',
            'office_address',
            'viewing_hours',
        ];

        $generalKeys = [
            'copyright_text',
            'developer_credits',
            'footer_insights_title',
            'footer_insights_desc',
            'nav_location_label',
            'nav_location_url',
            'nav_concept_label',
            'nav_concept_url',
            'nav_units_label',
            'nav_units_url',
            'book_link_url',
        ];

        foreach ($contactKeys as $key) {
            SiteSetting::setValue($key, (string) $request->input($key, ''), 'contact');
        }
        foreach ($generalKeys as $key) {
            SiteSetting::setValue($key, (string) $request->input($key, ''), 'general');
        }

        if ($request->filled('contact_title')) {
            ContentSection::updateOrCreate(['section_key' => 'contact'], [
                'eyebrow' => $request->input('contact_eyebrow', 'PRIVATE CONSULTATION'),
                'title' => $request->input('contact_title', 'Begin a'),
                'italic_part' => $request->input('contact_italic', 'Conversation'),
                'subtitle' => $request->input('contact_subtitle', ''),
                'cta_text' => $request->input('contact_cta', 'REQUEST PRIVATE CONSULTATION'),
            ]);
        }

        return back()->with('success', 'Pengaturan Kontak, Brand & Footer berhasil disimpan.');
    }

    /* =====================================================
       ADMIN ACCOUNT PROFILE & PASSWORD
       ===================================================== */

    public function profile()
    {
        return view('admin.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['new_password'])) {
            if (empty($data['current_password']) || !Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
            }
            $user->password = Hash::make($data['new_password']);
        }

        $user->save();
        return back()->with('success', 'Profil & kredensial administrator berhasil diperbarui.');
    }
}
