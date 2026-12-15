@extends('admin.layout')

@section('title', 'Curated Residences')
@section('page_title', 'Curated Residences & Portfolio Units')

@section('content')
  <!-- Main Units Table -->
  <div class="card">
    <div class="card-header" style="flex-wrap:wrap;">
      <div>
        <div class="card-title">Curated Portfolio Listings ({{ $units->total() }} Units)</div>
        <div class="card-sub">Kelola unit apartemen, pilihan 4 Featured (2&times;2 Grid), harga, halaman detail (/residences/slug), foto interior &amp; floor plans</div>
      </div>

      <div class="toolbar-actions">
        <form method="GET" action="{{ route('admin.units') }}" class="toolbar-actions">
          <select name="category" class="form-select" style="width:145px;" onchange="this.form.submit()">
            <option value="All">All Categories</option>
            @foreach(['2 Bedroom', '3 Bedroom', '4 Bedroom', 'Penthouse'] as $cat)
              <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
          <input type="text" name="q" class="form-control" style="width:170px;" placeholder="Cari unit / zone..." value="{{ $search }}">
          <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalPortfolioCopy')">Header Copy</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddUnit')">+ Add Unit</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Preview</th>
            <th>Unit &amp; Zone</th>
            <th>Specs</th>
            <th>Starting Price</th>
            <th>Media</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($units as $unit)
            <tr>
              <td><img src="{{ $unit->cover_image }}" alt="{{ $unit->title }}" class="thumb-preview"></td>
              <td>
                <div style="font-size:10px;color:var(--gold-primary);font-weight:700;letter-spacing:0.1em;">{{ $unit->code }} &bull; {{ $unit->tag }}</div>
                <strong style="font-size:13.5px;">{{ $unit->title }}</strong>
                <div style="font-size:11px;color:var(--text-muted);">{{ $unit->zone_label }} ({{ $unit->zone_key }})</div>
              </td>
              <td style="font-size:12px;">
                {{ $unit->beds }} Beds &bull; {{ $unit->baths }} Baths<br>
                <span style="color:var(--text-muted);">{{ $unit->size }} &bull; {{ $unit->category }}</span>
              </td>
              <td>
                <strong>{{ $unit->starting_price }}</strong><br>
                <span style="font-size:11px;color:var(--text-muted);">Filter: {{ $unit->price_num }}M</span>
              </td>
              <td style="font-size:12px;">
                {{ $unit->photos_count }} Photos<br>
                <span style="color:var(--text-muted);">{{ $unit->floor_plans_count }} Floor Plans</span>
              </td>
              <td>
                <span class="badge {{ $unit->is_active ? 'badge-active' : 'badge-muted' }}">
                  {{ $unit->is_active ? $unit->status : 'Hidden' }}
                </span>
                @if($unit->is_featured)
                  <div style="margin-top:4px;"><span class="badge" style="background:rgba(197,168,128,0.2);color:var(--gold-light);border:1px solid rgba(197,168,128,0.4);">Featured 2&times;2</span></div>
                @endif
              </td>
              <td class="td-actions">
                <div class="action-group">
                  <form method="POST" action="{{ route('admin.units.toggle-featured', $unit->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" title="Toggle 4 Featured Grid">
                      {{ $unit->is_featured ? 'Unfeature' : 'Feature' }}
                    </button>
                  </form>
                  <a href="/residences/{{ $unit->slug }}" target="_blank" class="btn btn-outline btn-sm">Page &nearr;</a>
                  <a href="{{ route('admin.units.edit', $unit->id) }}" class="btn btn-outline btn-sm">Edit &amp; Gallery</a>
                  <form method="POST" action="{{ route('admin.units.destroy', $unit->id) }}" onsubmit="return confirm('Hapus unit ini secara permanen?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);">Tidak ada unit yang cocok dengan filter saat ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:16px;">{{ $units->links() }}</div>
  </div>

  <!-- Section Header Modal -->
  <div class="admin-modal-overlay" id="modalPortfolioCopy">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">Featured Residences Header Copy</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalPortfolioCopy')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.units.copy') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Eyebrow</label>
          <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $portfolioSection?->eyebrow) }}">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $portfolioSection?->title) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Italic Word</label>
            <input type="text" name="italic_part" class="form-control" value="{{ old('italic_part', $portfolioSection?->italic_part) }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Subtitle</label>
          <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $portfolioSection?->subtitle) }}">
        </div>
        <div class="form-group">
          <label class="form-label">CTA Link Label</label>
          <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $portfolioSection?->cta_text) }}">
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalPortfolioCopy')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Header Copy</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Add New Unit Modal -->
  <div class="admin-modal-overlay" id="modalAddUnit">
    <div class="admin-modal-box" style="max-width:760px;">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add New Curated Residence</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddUnit')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.units.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid-4">
          <div class="form-group">
            <label class="form-label">Unit Code</label>
            <input type="text" name="code" class="form-control" placeholder="UNIT 3BR-C" required>
          </div>
          <div class="form-group">
            <label class="form-label">Badge Tag</label>
            <input type="text" name="tag" class="form-control" placeholder="CORNER SUITE">
          </div>
          <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
              <option value="2 Bedroom">2 Bedroom</option>
              <option value="3 Bedroom">3 Bedroom</option>
              <option value="4 Bedroom">4 Bedroom</option>
              <option value="Penthouse">Penthouse</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="Available">Available</option>
              <option value="Limited">Limited</option>
              <option value="Exclusive">Exclusive</option>
              <option value="Reserved">Reserved</option>
            </select>
          </div>
        </div>

        <div class="grid-3">
          <div class="form-group">
            <label class="form-label">Unit Title</label>
            <input type="text" name="title" class="form-control" placeholder="3 Bedroom Type C Corner Sky" required>
          </div>
          <div class="form-group">
            <label class="form-label">Zone Key</label>
            <select name="zone_key" class="form-select" required>
              <option value="Low Zone">Low Zone</option>
              <option value="Mid Zone">Mid Zone</option>
              <option value="High Zone">High Zone</option>
              <option value="Apex Zone">Apex Zone</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Zone Display Label</label>
            <input type="text" name="zone_label" class="form-control" placeholder="SUDIRMAN CBD • LEVEL 30 – 45" required>
          </div>
        </div>

        <div class="grid-4">
          <div class="form-group">
            <label class="form-label">Beds</label>
            <input type="number" name="beds" class="form-control" value="3" min="1" required>
          </div>
          <div class="form-group">
            <label class="form-label">Baths</label>
            <input type="number" name="baths" class="form-control" value="3" min="1" required>
          </div>
          <div class="form-group">
            <label class="form-label">Size</label>
            <input type="text" name="size" class="form-control" placeholder="240 sqm" required>
          </div>
          <div class="form-group">
            <label class="form-label">Price Num (M Rp)</label>
            <input type="number" step="0.1" name="price_num" class="form-control" placeholder="21.5" required>
          </div>
        </div>

        <div class="grid-3">
          <div class="form-group">
            <label class="form-label">Starting Price Text</label>
            <input type="text" name="starting_price" class="form-control" placeholder="Rp 21.500.000.000" required>
          </div>
          <div class="form-group">
            <label class="form-label">Facing / View</label>
            <input type="text" name="facing" class="form-control" placeholder="South Facing • SCBD">
          </div>
          <div class="form-group">
            <label class="form-label">Cover Image</label>
            <input type="file" name="cover_file" class="form-control" accept="image/*">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" placeholder="Deskripsi keunggulan unit..."></textarea>
        </div>

        <label class="checkbox-row" style="margin-bottom:12px;">
          <input type="checkbox" name="is_featured" value="1">
          Tampilkan di 4 Featured Utama (Grid 2&times;2)
        </label>

        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddUnit')">Cancel</button>
          <button type="submit" class="btn btn-primary">Create Unit Residence</button>
        </div>
      </form>
    </div>
  </div>
@endsection
