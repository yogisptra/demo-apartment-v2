@extends('admin.layout')

@section('title', 'Edit Unit — ' . $unit->title)
@section('page_title', 'Edit Residence: ' . $unit->code)

@section('content')
  <div style="margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <a href="{{ route('admin.units') }}" class="btn btn-outline btn-sm">&larr; Back to Curated Residences</a>
    <a href="/residences/{{ $unit->slug }}" target="_blank" class="btn btn-outline btn-sm">Open Public Detail Page (/residences/{{ $unit->slug }}) &nearr;</a>
  </div>

  <!-- Unit Core Details -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">{{ $unit->title }}</div>
        <div class="card-sub">Slug identifier: <code>{{ $unit->slug }}</code></div>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.units.update', $unit->id) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="grid-4">
        <div class="form-group">
          <label class="form-label">Unit Code</label>
          <input type="text" name="code" class="form-control" value="{{ old('code', $unit->code) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Badge Tag</label>
          <input type="text" name="tag" class="form-control" value="{{ old('tag', $unit->tag) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Category</label>
          <select name="category" class="form-select" required>
            @foreach(['2 Bedroom', '3 Bedroom', '4 Bedroom', 'Penthouse'] as $cat)
              <option value="{{ $cat }}" {{ $unit->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Availability Status</label>
          <select name="status" class="form-select" required>
            @foreach(['Available', 'Limited', 'Exclusive', 'Reserved', 'Sold'] as $st)
              <option value="{{ $st }}" {{ $unit->status === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="grid-3">
        <div class="form-group">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $unit->title) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Zone Key</label>
          <select name="zone_key" class="form-select" required>
            @foreach(['Low Zone', 'Mid Zone', 'High Zone', 'Apex Zone'] as $zk)
              <option value="{{ $zk }}" {{ $unit->zone_key === $zk ? 'selected' : '' }}>{{ $zk }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Zone Display Label</label>
          <input type="text" name="zone_label" class="form-control" value="{{ old('zone_label', $unit->zone_label) }}" required>
        </div>
      </div>

      <div class="grid-4">
        <div class="form-group">
          <label class="form-label">Beds</label>
          <input type="number" name="beds" class="form-control" value="{{ old('beds', $unit->beds) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Baths</label>
          <input type="number" name="baths" class="form-control" value="{{ old('baths', $unit->baths) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Size</label>
          <input type="text" name="size" class="form-control" value="{{ old('size', $unit->size) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Sort Order</label>
          <input type="number" name="order" class="form-control" value="{{ old('order', $unit->order) }}" required>
        </div>
      </div>

      <div class="grid-3">
        <div class="form-group">
          <label class="form-label">Price Number (Miliar Rp)</label>
          <input type="number" step="0.1" name="price_num" class="form-control" value="{{ old('price_num', $unit->price_num) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Starting Price Text</label>
          <input type="text" name="starting_price" class="form-control" value="{{ old('starting_price', $unit->starting_price) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Facing / View Subtitle</label>
          <input type="text" name="facing" class="form-control" value="{{ old('facing', $unit->facing) }}">
        </div>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Cover Image Path / Upload</label>
          <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px;">
            <img src="{{ $unit->cover_image }}" alt="" class="thumb-preview">
            <input type="text" name="cover_image" class="form-control" value="{{ old('cover_image', $unit->cover_image) }}">
          </div>
          <input type="file" name="cover_file" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
          <label class="form-label">Skyline View Image &amp; Caption</label>
          <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px;">
            <img src="{{ $unit->view_image ?: $unit->cover_image }}" alt="" class="thumb-preview">
            <input type="text" name="view_image" class="form-control" value="{{ old('view_image', $unit->view_image) }}">
          </div>
          <div class="grid-2">
            <input type="file" name="view_file" class="form-control" accept="image/*">
            <input type="text" name="view_label" class="form-control" value="{{ old('view_label', $unit->view_label) }}" placeholder="View caption...">
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Architectural Description</label>
        <textarea name="description" class="form-control">{{ old('description', $unit->description) }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Architectural Specifications (Detail Page Specs)</label>
        <div id="specsContainer">
          @foreach(($unit->specs ?? []) as $sp)
            <div class="grid-2" style="margin-bottom:8px;">
              <input type="text" name="spec_labels[]" class="form-control" value="{{ $sp['label'] ?? '' }}" placeholder="Spec Label (e.g. Private Lift)">
              <input type="text" name="spec_vals[]" class="form-control" value="{{ $sp['val'] ?? '' }}" placeholder="Spec Value">
            </div>
          @endforeach
          <div class="grid-2" style="margin-bottom:8px;">
            <input type="text" name="spec_labels[]" class="form-control" placeholder="+ Add Spec Label (optional)">
            <input type="text" name="spec_vals[]" class="form-control" placeholder="Spec Value">
          </div>
        </div>
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:16px;">
        <div style="display:flex;gap:18px;flex-wrap:wrap;">
          <label class="checkbox-row">
            <input type="checkbox" name="is_active" value="1" {{ $unit->is_active ? 'checked' : '' }}>
            Tampilkan Unit ini di Landing Page
          </label>
          <label class="checkbox-row">
            <input type="checkbox" name="is_featured" value="1" {{ $unit->is_featured ? 'checked' : '' }}>
            Tampilkan di 4 Featured Utama (Grid 2&times;2)
          </label>
        </div>
        <button type="submit" class="btn btn-primary">Save Unit Changes</button>
      </div>
    </form>
  </div>

  <!-- Show Unit Photos & Floor Plans Tables -->
  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Interior Show Unit Gallery ({{ $unit->photos->count() }})</div>
          <div class="card-sub">Foto interior untuk modal Gallery View</div>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddUnitPhoto')">+ Add Photo</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Preview</th>
              <th>Caption</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($unit->photos as $photo)
              <tr>
                <td><img src="{{ $photo->image_path }}" class="thumb-preview" alt=""></td>
                <td style="font-size:12.5px;">{{ $photo->caption }}</td>
                <td class="td-actions">
                  <form method="POST" action="{{ route('admin.units.photos.destroy', $photo->id) }}" onsubmit="return confirm('Hapus foto ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="3" style="text-align:center;color:var(--text-muted);">Belum ada foto galeri.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Architectural Floor Plans ({{ $unit->floorPlans->count() }})</div>
          <div class="card-sub">Denah unit untuk modal Floor Plans tab</div>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddFloorPlan')">+ Add Floor Plan</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Blueprint</th>
              <th>Layout &amp; Size</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($unit->floorPlans as $fp)
              <tr>
                <td><img src="{{ $fp->image_path }}" class="thumb-preview" alt=""></td>
                <td>
                  <strong style="font-size:13px;">{{ $fp->name }}</strong><br>
                  <span style="font-size:11px;color:var(--text-muted);">{{ $fp->size }}</span>
                </td>
                <td class="td-actions">
                  <form method="POST" action="{{ route('admin.units.floorplans.destroy', $fp->id) }}" onsubmit="return confirm('Hapus floor plan ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="3" style="text-align:center;color:var(--text-muted);">Belum ada floor plan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- MODAL: Add Unit Photo -->
  <div class="admin-modal-overlay" id="modalAddUnitPhoto">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Interior Photo</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddUnitPhoto')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.units.photos.store', $unit->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Photo Caption</label>
          <input type="text" name="caption" class="form-control" placeholder="Living &amp; Dining Hall">
        </div>
        <div class="form-group">
          <label class="form-label">Upload Image File</label>
          <input type="file" name="image_file" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
          <label class="form-label">Or Image URL / Path</label>
          <input type="text" name="image_path" class="form-control" placeholder="/assets/images/show-units/...">
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddUnitPhoto')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Photo</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: Add Floor Plan -->
  <div class="admin-modal-overlay" id="modalAddFloorPlan">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Architectural Floor Plan</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddFloorPlan')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.units.floorplans.store', $unit->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Floor Plan Name</label>
            <input type="text" name="name" class="form-control" placeholder="Type B Layout" required>
          </div>
          <div class="form-group">
            <label class="form-label">Size Label</label>
            <input type="text" name="size" class="form-control" placeholder="190 sqm">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Upload Blueprint Image</label>
          <input type="file" name="image_file" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
          <label class="form-label">Or Blueprint URL / Path</label>
          <input type="text" name="image_path" class="form-control" placeholder="/assets/images/floorplans/...">
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddFloorPlan')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Floor Plan</button>
        </div>
      </form>
    </div>
  </div>
@endsection
