@extends('admin.layout')

@section('title', 'SEO & Search Console')
@section('page_title', 'SEO, Open Graph & Indexing Control')

@section('content')
  <form method="POST" action="{{ route('admin.seo.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="grid-2">
      <!-- Core Search Meta Tags -->
      <div class="card">
        <div class="card-header">
          <div>
            <div class="card-title">Search Engine Meta Tags</div>
            <div class="card-sub">Kontrol judul, deskripsi, canonical URL, dan Google SERP snippet</div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Meta Title (Disarankan 50&ndash;65 karakter)</label>
          <input type="text" name="seo_title" id="seoTitleInput" class="form-control" value="{{ old('seo_title', $seo['seo_title'] ?? '') }}" required>
          <div class="form-hint"><span id="seoTitleCount">0</span> karakter</div>
        </div>

        <div class="form-group">
          <label class="form-label">Meta Description (Disarankan 130&ndash;160 karakter)</label>
          <textarea name="seo_description" id="seoDescInput" class="form-control" required>{{ old('seo_description', $seo['seo_description'] ?? '') }}</textarea>
          <div class="form-hint"><span id="seoDescCount">0</span> karakter</div>
        </div>

        <div class="form-group">
          <label class="form-label">Meta Keywords (Pisahkan dengan koma)</label>
          <input type="text" name="seo_keywords" class="form-control" value="{{ old('seo_keywords', $seo['seo_keywords'] ?? '') }}">
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Author / Publisher</label>
            <input type="text" name="seo_author" class="form-control" value="{{ old('seo_author', $seo['seo_author'] ?? '') }}">
          </div>
          <div class="form-group">
            <label class="form-label">Robots Directive</label>
            <select name="seo_robots" class="form-select">
              @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $opt)
                <option value="{{ $opt }}" {{ ($seo['seo_robots'] ?? '') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Canonical Domain URL</label>
          <input type="url" name="seo_canonical_url" id="seoCanonicalInput" class="form-control" value="{{ old('seo_canonical_url', $seo['seo_canonical_url'] ?? '') }}" placeholder="https://twosudirman.co.id">
          <div class="form-hint">Digunakan otomatis di <code>&lt;link rel="canonical"&gt;</code>, <code>sitemap.xml</code>, dan <code>robots.txt</code>.</div>
        </div>
      </div>

      <!-- Live Google SERP Preview + Open Graph -->
      <div>
        <div class="card">
          <div class="card-header">
            <div>
              <div class="card-title">Live Google SERP Preview</div>
              <div class="card-sub">Simulasi tampilan hasil pencarian Google secara real-time</div>
            </div>
          </div>
          <div style="background:#fff;color:#202124;padding:18px;border-radius:10px;font-family:Arial,sans-serif;overflow-wrap:anywhere;">
            <div id="serpUrl" style="font-size:12px;color:#3c4043;margin-bottom:4px;">{{ $seo['seo_canonical_url'] ?? 'https://twosudirman.co.id' }}</div>
            <div id="serpTitle" style="font-size:19px;color:#1a0dab;font-weight:500;margin-bottom:4px;line-height:1.3;">{{ $seo['seo_title'] ?? '' }}</div>
            <div id="serpDesc" style="font-size:13px;color:#4d5156;line-height:1.45;">{{ $seo['seo_description'] ?? '' }}</div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div>
              <div class="card-title">Open Graph &amp; Social Share</div>
              <div class="card-sub">Preview kartu WhatsApp, LinkedIn, Instagram &amp; X (Twitter)</div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">OG Title</label>
            <input type="text" name="og_title" class="form-control" value="{{ old('og_title', $seo['og_title'] ?? '') }}">
          </div>
          <div class="form-group">
            <label class="form-label">OG Description</label>
            <textarea name="og_description" class="form-control" style="min-height:68px;">{{ old('og_description', $seo['og_description'] ?? '') }}</textarea>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">OG Image Path</label>
              <input type="text" name="og_image" class="form-control" value="{{ old('og_image', $seo['og_image'] ?? '') }}">
            </div>
            <div class="form-group">
              <label class="form-label">Upload New OG Image (1200x630)</label>
              <input type="file" name="og_image_file" class="form-control" accept="image/*">
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">OG Type</label>
              <input type="text" name="og_type" class="form-control" value="{{ old('og_type', $seo['og_type'] ?? 'website') }}">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Twitter Card Type</label>
              <select name="twitter_card" class="form-select">
                <option value="summary_large_image" {{ ($seo['twitter_card'] ?? '') === 'summary_large_image' ? 'selected' : '' }}>summary_large_image</option>
                <option value="summary" {{ ($seo['twitter_card'] ?? '') === 'summary' ? 'selected' : '' }}>summary</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Schema.org & Analytics Pixels -->
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Schema.org Structured Data &amp; Analytics Tracking</div>
          <div class="card-sub">Verifikasi Google Search Console, GA4, Tag Manager, Meta Pixel &amp; JSON-LD</div>
        </div>
      </div>
      <div class="grid-3">
        <div class="form-group">
          <label class="form-label">Google Site Verification Code</label>
          <input type="text" name="google_site_verification" class="form-control" value="{{ old('google_site_verification', $seo['google_site_verification'] ?? '') }}" placeholder="e.g. abc123xyz...">
        </div>
        <div class="form-group">
          <label class="form-label">Google Analytics 4 ID</label>
          <input type="text" name="google_analytics_id" class="form-control" value="{{ old('google_analytics_id', $seo['google_analytics_id'] ?? '') }}" placeholder="G-XXXXXXXXXX">
        </div>
        <div class="form-group">
          <label class="form-label">Google Tag Manager ID</label>
          <input type="text" name="gtm_id" class="form-control" value="{{ old('gtm_id', $seo['gtm_id'] ?? '') }}" placeholder="GTM-XXXXXXX">
        </div>
        <div class="form-group">
          <label class="form-label">Meta / Facebook Pixel ID</label>
          <input type="text" name="meta_pixel_id" class="form-control" value="{{ old('meta_pixel_id', $seo['meta_pixel_id'] ?? '') }}" placeholder="1234567890123">
        </div>
        <div class="form-group">
          <label class="form-label">Schema.org @type</label>
          <select name="schema_type" class="form-select">
            @foreach(['ApartmentComplex', 'Residence', 'RealEstateAgent', 'Place'] as $stype)
              <option value="{{ $stype }}" {{ ($seo['schema_type'] ?? 'ApartmentComplex') === $stype ? 'selected' : '' }}>{{ $stype }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Schema Price Range</label>
          <input type="text" name="schema_price_range" class="form-control" value="{{ old('schema_price_range', $seo['schema_price_range'] ?? '') }}" placeholder="Rp 14.5 M – Rp 58 M">
        </div>
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-top:8px;">
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <a href="{{ route('sitemap') }}" target="_blank" class="btn btn-outline btn-sm">Open /sitemap.xml &nearr;</a>
          <a href="{{ route('robots') }}" target="_blank" class="btn btn-outline btn-sm">Open /robots.txt &nearr;</a>
        </div>
        <button type="submit" class="btn btn-primary">Save All SEO Settings</button>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  (function() {
    var titleEl = document.getElementById('seoTitleInput');
    var descEl = document.getElementById('seoDescInput');
    var urlEl = document.getElementById('seoCanonicalInput');
    function syncSerp() {
      document.getElementById('seoTitleCount').textContent = titleEl.value.length;
      document.getElementById('seoDescCount').textContent = descEl.value.length;
      document.getElementById('serpTitle').textContent = titleEl.value || 'Two Sudirman Private Residences';
      document.getElementById('serpDesc').textContent = descEl.value || '';
      document.getElementById('serpUrl').textContent = urlEl.value || 'https://twosudirman.co.id';
    }
    titleEl.addEventListener('input', syncSerp);
    descEl.addEventListener('input', syncSerp);
    urlEl.addEventListener('input', syncSerp);
    syncSerp();
  })();
</script>
@endpush
