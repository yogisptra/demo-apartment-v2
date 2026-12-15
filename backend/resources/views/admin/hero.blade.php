@extends('admin.layout')

@section('title', 'Hero 3 Slides & Banner')
@section('page_title', 'Hero 3-Slide Showcase & Skyline Banner')

@section('content')
  <!-- Table 1: Hero Carousel Slides -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Hero Vertical Scroll Slides ({{ $slides->count() }})</div>
        <div class="card-sub">Daftar foto &amp; teks showcase vertikal tepi-ke-tepi (gaya Patek scroll parallax) pada Hero section</div>
      </div>
      <div class="toolbar-actions">
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddSlide')">+ Add Slide</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Preview</th>
            <th>Index</th>
            <th>Slide Title</th>
            <th>Position</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($slides as $slide)
            <tr>
              <td>#{{ $slide->order }}</td>
              <td><img src="{{ $slide->image_path }}" alt="{{ $slide->title }}" class="thumb-preview"></td>
              <td><strong style="color:var(--gold-primary);">{{ $slide->index_label }}</strong></td>
              <td>
                <strong>{{ $slide->title }}</strong><br>
                <span style="font-size:11px;color:var(--text-muted);">{{ $slide->image_path }}</span>
              </td>
              <td style="font-size:12px;color:var(--text-muted);">{{ $slide->object_position ?: 'center center' }}</td>
              <td>
                <span class="badge {{ $slide->is_active ? 'badge-active' : 'badge-muted' }}">
                  {{ $slide->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td class="td-actions">
                <div class="action-group">
                  <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalEditSlide-{{ $slide->id }}')">Edit</button>
                  <form method="POST" action="{{ route('admin.hero.slides.destroy', $slide->id) }}" onsubmit="return confirm('Hapus slide ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);">Belum ada slide Hero.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Table 2: Hero Display Copy & Skyline Banner -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Hero Copy &amp; Skyline Interstitial Banner</div>
        <div class="card-sub">Judul editorial Hero &amp; gambar banner pemisah sebelum Contact section</div>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Section</th>
            <th>Eyebrow</th>
            <th>Headline</th>
            <th>Highlight / Image</th>
            <th style="text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Hero Display</strong></td>
            <td style="font-size:12px;color:var(--text-muted);">{{ $heroSection?->eyebrow ?: '-' }}</td>
            <td>{{ $heroSection?->title }} <em>{{ $heroSection?->italic_part }}</em> {{ $heroSection?->subtitle }}</td>
            <td style="font-size:12px;color:var(--gold-primary);">CTA: {{ $heroSection?->cta_text }}</td>
            <td class="td-actions">
              <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalHeroCopy')">Edit Copy</button>
            </td>
          </tr>
          <tr>
            <td><strong>Skyline Banner</strong></td>
            <td style="font-size:12px;color:var(--text-muted);">{{ $bannerSection?->eyebrow ?: '-' }}</td>
            <td>{{ $bannerSection?->title }} <em>{{ $bannerSection?->italic_part }}</em></td>
            <td>
              @if($bannerSection?->image_path)
                <img src="{{ $bannerSection->image_path }}" alt="Banner" class="thumb-preview">
              @endif
            </td>
            <td class="td-actions">
              <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalBannerCopy')">Edit Banner</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODALS -->
  @foreach($slides as $slide)
    <div class="admin-modal-overlay" id="modalEditSlide-{{ $slide->id }}">
      <div class="admin-modal-box">
        <div class="admin-modal-header">
          <div class="admin-modal-title">Edit Slide {{ $slide->index_label }}</div>
          <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalEditSlide-{{ $slide->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.hero.slides.update', $slide->id) }}" enctype="multipart/form-data">
          @csrf @method('PUT')
          <div class="grid-3">
            <div class="form-group">
              <label class="form-label">Index Label</label>
              <input type="text" name="index_label" class="form-control" value="{{ $slide->index_label }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Object Position</label>
              <input type="text" name="object_position" class="form-control" value="{{ $slide->object_position }}">
            </div>
            <div class="form-group">
              <label class="form-label">Order</label>
              <input type="number" name="order" class="form-control" value="{{ $slide->order }}" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Slide Title Label</label>
            <input type="text" name="title" class="form-control" value="{{ $slide->title }}" required>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Kicker / Eyebrow Slide</label>
              <input type="text" name="kicker" class="form-control" value="{{ $slide->kicker }}" placeholder="ELEVATED SKYLINE LIVING">
            </div>
            <div class="form-group">
              <label class="form-label">CTA Button Label</label>
              <input type="text" name="cta_label" class="form-control" value="{{ $slide->cta_label }}" placeholder="EXPLORE RESIDENCES">
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">CTA Target Anchor / URL</label>
              <input type="text" name="cta_target" class="form-control" value="{{ $slide->cta_target }}" placeholder="#page-3">
            </div>
            <div class="form-group">
              <label class="form-label">Slide Description</label>
              <input type="text" name="description" class="form-control" value="{{ $slide->description }}" placeholder="Deskripsi singkat slide...">
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Image Path</label>
              <input type="text" name="image_path" class="form-control" value="{{ $slide->image_path }}">
            </div>
            <div class="form-group">
              <label class="form-label">Upload Replacement Image</label>
              <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>
          </div>
          <label class="checkbox-row">
            <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}> Tampilkan Slide Ini di Hero
          </label>
          <div class="admin-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalEditSlide-{{ $slide->id }}')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Slide</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <div class="admin-modal-overlay" id="modalAddSlide">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Hero Building Slide</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddSlide')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.hero.slides.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid-3">
          <div class="form-group">
            <label class="form-label">Index (04)</label>
            <input type="text" name="index_label" class="form-control" placeholder="04" required>
          </div>
          <div class="form-group">
            <label class="form-label">Object Position</label>
            <input type="text" name="object_position" class="form-control" value="center center">
          </div>
          <div class="form-group">
            <label class="form-label">Order</label>
            <input type="number" name="order" class="form-control" value="{{ ($slides->max('order') ?? 0) + 1 }}" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Slide Title</label>
          <input type="text" name="title" class="form-control" placeholder="Evening Sky Deck" required>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Kicker / Eyebrow</label>
            <input type="text" name="kicker" class="form-control" placeholder="ELEVATED SKYLINE LIVING">
          </div>
          <div class="form-group">
            <label class="form-label">CTA Button Label</label>
            <input type="text" name="cta_label" class="form-control" placeholder="EXPLORE RESIDENCES">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">CTA Target</label>
            <input type="text" name="cta_target" class="form-control" placeholder="#page-3">
          </div>
          <div class="form-group">
            <label class="form-label">Slide Description</label>
            <input type="text" name="description" class="form-control" placeholder="Deskripsi singkat slide...">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Image URL / Path</label>
            <input type="text" name="image_path" class="form-control" placeholder="/assets/images/...">
          </div>
          <div class="form-group">
            <label class="form-label">Or Upload Photo</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
          </div>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddSlide')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Slide</button>
        </div>
      </form>
    </div>
  </div>

  <div class="admin-modal-overlay" id="modalHeroCopy">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">Edit Hero Display Copy</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalHeroCopy')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.hero.copy') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Eyebrow Tag</label>
          <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $heroSection?->eyebrow) }}">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Headline Prefix</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $heroSection?->title) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Italic Highlight</label>
            <input type="text" name="italic_part" class="form-control" value="{{ old('italic_part', $heroSection?->italic_part) }}">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Headline Suffix</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $heroSection?->subtitle) }}">
          </div>
          <div class="form-group">
            <label class="form-label">Search Button Label</label>
            <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $heroSection?->cta_text) }}">
          </div>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalHeroCopy')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Hero Copy</button>
        </div>
      </form>
    </div>
  </div>

  <div class="admin-modal-overlay" id="modalBannerCopy">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">Edit Skyline Interstitial Banner</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalBannerCopy')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.hero.banner') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Banner Eyebrow</label>
          <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $bannerSection?->eyebrow) }}">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Headline Text</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $bannerSection?->title) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Italic Highlight</label>
            <input type="text" name="italic_part" class="form-control" value="{{ old('italic_part', $bannerSection?->italic_part) }}">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Banner Image Path</label>
            <input type="text" name="image_path" class="form-control" value="{{ old('image_path', $bannerSection?->image_path) }}">
          </div>
          <div class="form-group">
            <label class="form-label">Upload Replacement Image</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
          </div>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalBannerCopy')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Banner</button>
        </div>
      </form>
    </div>
  </div>
@endsection
