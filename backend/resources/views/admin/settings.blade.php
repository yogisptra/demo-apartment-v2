@extends('admin.layout')

@section('title', 'Contact & Footer Settings')
@section('page_title', 'Brand, Contact Concierge & Footer Settings')

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <div class="grid-2">
      <div class="card">
        <div class="card-header">
          <div>
            <div class="card-title">Concierge Contact &amp; WhatsApp Routing</div>
            <div class="card-sub">Digunakan pada Navbar, Enquiry Section, Floating WhatsApp Button &amp; Footer</div>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Brand Display Name</label>
          <input type="text" name="brand_name" class="form-control" value="{{ old('brand_name', $settings['brand_name'] ?? 'TWO SUDIRMAN') }}" required>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">WhatsApp Number (628... tanpa +)</label>
            <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">WhatsApp Display Label</label>
            <input type="text" name="whatsapp_display" class="form-control" value="{{ old('whatsapp_display', $settings['whatsapp_display'] ?? '') }}">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Office Phone</label>
            <input type="text" name="office_phone" class="form-control" value="{{ old('office_phone', $settings['office_phone'] ?? '') }}">
          </div>
          <div class="form-group">
            <label class="form-label">Official Email</label>
            <input type="email" name="official_email" class="form-control" value="{{ old('official_email', $settings['official_email'] ?? '') }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Gallery / Office Address</label>
          <textarea name="office_address" class="form-control" style="min-height:66px;">{{ old('office_address', $settings['office_address'] ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Viewing Gallery Hours</label>
          <input type="text" name="viewing_hours" class="form-control" value="{{ old('viewing_hours', $settings['viewing_hours'] ?? '') }}">
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div>
            <div class="card-title">Contact Section &amp; Footer Copy</div>
            <div class="card-sub">Konten pada CTA Enquiry dan Footer bawah</div>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Contact Eyebrow</label>
          <input type="text" name="contact_eyebrow" class="form-control" value="{{ old('contact_eyebrow', $contactSection?->eyebrow) }}">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Contact Title</label>
            <input type="text" name="contact_title" class="form-control" value="{{ old('contact_title', $contactSection?->title) }}">
          </div>
          <div class="form-group">
            <label class="form-label">Contact Italic</label>
            <input type="text" name="contact_italic" class="form-control" value="{{ old('contact_italic', $contactSection?->italic_part) }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Contact Subtitle</label>
          <textarea name="contact_subtitle" class="form-control" style="min-height:66px;">{{ old('contact_subtitle', $contactSection?->subtitle) }}</textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Footer Newsletter Heading</label>
          <input type="text" name="footer_insights_title" class="form-control" value="{{ old('footer_insights_title', $settings['footer_insights_title'] ?? '') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Footer Newsletter Description</label>
          <textarea name="footer_insights_desc" class="form-control" style="min-height:60px;">{{ old('footer_insights_desc', $settings['footer_insights_desc'] ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Copyright Line</label>
          <input type="text" name="copyright_text" class="form-control" value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}">
        </div>
        <input type="hidden" name="contact_cta" value="{{ $contactSection?->cta_text ?? 'REQUEST PRIVATE CONSULTATION' }}">
        <input type="hidden" name="developer_credits" value="{{ $settings['developer_credits'] ?? '' }}">
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">3 Bubble Navigation &amp; Book Link Target (Page 1 &amp; Page 6)</div>
          <div class="card-sub">Isi <code>#page-2</code>, <code>#page-3</code>, <code>#page-4</code> untuk scroll otomatis ke halaman bawah, atau URL lengkap (<code>https://...</code>) jika diarahkan ke domain berikutnya</div>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Element</th>
              <th>Button / Bubble Label</th>
              <th>Target Anchor / Destination Domain URL</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Bubble 1 (Location)</strong></td>
              <td><input type="text" name="nav_location_label" class="form-control" value="{{ old('nav_location_label', $settings['nav_location_label'] ?? 'LOCATION') }}"></td>
              <td><input type="text" name="nav_location_url" class="form-control" value="{{ old('nav_location_url', $settings['nav_location_url'] ?? '#page-2') }}" placeholder="#page-2 or https://..."></td>
            </tr>
            <tr>
              <td><strong>Bubble 2 (Concept / Masterplan &amp; Facilities)</strong></td>
              <td><input type="text" name="nav_concept_label" class="form-control" value="{{ old('nav_concept_label', $settings['nav_concept_label'] ?? 'CONCEPT') }}"></td>
              <td><input type="text" name="nav_concept_url" class="form-control" value="{{ old('nav_concept_url', $settings['nav_concept_url'] ?? '#page-4') }}" placeholder="#page-4 or https://..."></td>
            </tr>
            <tr>
              <td><strong>Bubble 3 (Units)</strong></td>
              <td><input type="text" name="nav_units_label" class="form-control" value="{{ old('nav_units_label', $settings['nav_units_label'] ?? 'UNITS') }}"></td>
              <td><input type="text" name="nav_units_url" class="form-control" value="{{ old('nav_units_url', $settings['nav_units_url'] ?? '#page-3') }}" placeholder="#page-3 or https://..."></td>
            </tr>
            <tr>
              <td><strong>Page 6 Book Link Target</strong></td>
              <td><span style="font-size:12px;color:var(--text-muted);">Book Private Viewing Link</span></td>
              <td><input type="text" name="book_link_url" class="form-control" value="{{ old('book_link_url', $settings['book_link_url'] ?? '#page-6') }}" placeholder="#page-6 or https://cal.com/..."></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Save All Settings</button>
  </form>
@endsection
