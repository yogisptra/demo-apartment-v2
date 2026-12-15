@extends('admin.layout')

@section('title', 'Sanctuary & Transit')
@section('page_title', 'Sanctuary Facilities & Transit Accessibility')

@section('content')
  <!-- Table 1: Sanctuary Portrait Cards -->
  <div class="card">
    <div class="card-header" style="flex-wrap:wrap;">
      <div>
        <div class="card-title">Sanctuary Portrait Cards ({{ $facilities->total() }})</div>
        <div class="card-sub">Kartu fasilitas potret pada section Sanctuary &amp; Facilities</div>
      </div>
      <div class="toolbar-actions">
        <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalSanctuaryCopy')">Header Copy</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddFacility')">+ Add Sanctuary Card</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Preview</th>
            <th>Eyebrow Badge</th>
            <th>Title &amp; Description</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($facilities as $f)
            <tr>
              <td>#{{ $f->order }}</td>
              <td><img src="{{ $f->image_path }}" alt="{{ $f->title }}" class="thumb-preview"></td>
              <td><span style="font-size:11px;font-weight:700;color:var(--gold-primary);letter-spacing:0.08em;">{{ $f->count_label }}</span></td>
              <td style="max-width:340px;">
                <strong>{{ $f->title }}</strong>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ \Illuminate\Support\Str::limit($f->description, 95) }}</div>
              </td>
              <td>
                <span class="badge {{ $f->is_active ? 'badge-active' : 'badge-muted' }}">
                  {{ $f->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td class="td-actions">
                <div class="action-group">
                  <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalEditFacility-{{ $f->id }}')">Edit</button>
                  <form method="POST" action="{{ route('admin.sanctuary.facilities.destroy', $f->id) }}" onsubmit="return confirm('Hapus kartu Sanctuary ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);">Belum ada kartu fasilitas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;">{{ $facilities->links() }}</div>
  </div>

  <!-- Table 2: Location & Transit Accessibility -->
  <div class="card">
    <div class="card-header" style="flex-wrap:wrap;">
      <div>
        <div class="card-title">Location Showcase &amp; Transit Accessibility ({{ $transits->total() }})</div>
        <div class="card-sub">Foto udara kawasan, judul editorial Location (Page 2), dan grid jarak transit Bundaran HI, Dukuh Atas MRT, SCBD &amp; Senayan</div>
      </div>
      <div class="toolbar-actions">
        <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalLocationCopy')">Edit Location Showcase</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddTransit')">+ Add Transit Route</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Time</th>
            <th>Destination &amp; Hub</th>
            <th>Google Maps Link</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transits as $tr)
            <tr>
              <td>#{{ $tr->order }}</td>
              <td><strong style="color:var(--gold-primary);">{{ $tr->mins }}</strong></td>
              <td><strong>{{ $tr->label }}</strong></td>
              <td style="font-size:12px;">
                <a href="{{ $tr->map_url }}" target="_blank" style="color:var(--text-muted);text-decoration:underline;">
                  {{ \Illuminate\Support\Str::limit($tr->map_url, 48) }}
                </a>
              </td>
              <td>
                <span class="badge {{ $tr->is_active ? 'badge-active' : 'badge-muted' }}">
                  {{ $tr->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td class="td-actions">
                <div class="action-group">
                  <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalEditTransit-{{ $tr->id }}')">Edit</button>
                  <form method="POST" action="{{ route('admin.sanctuary.transits.destroy', $tr->id) }}" onsubmit="return confirm('Hapus rute ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);">Belum ada milestone transit.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;">{{ $transits->links() }}</div>
  </div>

  <!-- MODAL: Location Showcase Copy & Aerial Photo -->
  <div class="admin-modal-overlay" id="modalLocationCopy">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">Edit Location &amp; Connectivity Showcase</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalLocationCopy')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.sanctuary.location') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Eyebrow</label>
          <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $locationSection?->eyebrow ?? 'SUDIRMAN GOLDEN TRIANGLE') }}">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $locationSection?->title ?? 'The Epicenter of') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Italic Highlight</label>
            <input type="text" name="italic_part" class="form-control" value="{{ old('italic_part', $locationSection?->italic_part ?? 'Sudirman CBD') }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="subtitle" class="form-control">{{ old('subtitle', $locationSection?->subtitle) }}</textarea>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Aerial Visual Image Path</label>
            <input type="text" name="image_path" class="form-control" value="{{ old('image_path', $locationSection?->image_path ?? '/assets/images/location-aerial.jpg') }}">
          </div>
          <div class="form-group">
            <label class="form-label">Upload Replacement Image</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
          </div>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalLocationCopy')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Location Showcase</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODALS: Header Copy -->
  <div class="admin-modal-overlay" id="modalSanctuaryCopy">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">Edit Sanctuary Header Copy</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalSanctuaryCopy')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.sanctuary.copy') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Eyebrow</label>
          <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $sanctuarySection?->eyebrow) }}">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $sanctuarySection?->title) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Italic Highlight</label>
            <input type="text" name="italic_part" class="form-control" value="{{ old('italic_part', $sanctuarySection?->italic_part) }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Subtitle Description</label>
          <textarea name="subtitle" class="form-control">{{ old('subtitle', $sanctuarySection?->subtitle) }}</textarea>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalSanctuaryCopy')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Header</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODALS: Edit Sanctuary Cards -->
  @foreach($facilities as $f)
    <div class="admin-modal-overlay" id="modalEditFacility-{{ $f->id }}">
      <div class="admin-modal-box">
        <div class="admin-modal-header">
          <div class="admin-modal-title">Edit Sanctuary: {{ $f->title }}</div>
          <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalEditFacility-{{ $f->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.sanctuary.facilities.update', $f->id) }}" enctype="multipart/form-data">
          @csrf @method('PUT')
          <div class="grid-3">
            <div class="form-group">
              <label class="form-label">Eyebrow Badge</label>
              <input type="text" name="count_label" class="form-control" value="{{ $f->count_label }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Card Title</label>
              <input type="text" name="title" class="form-control" value="{{ $f->title }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Order</label>
              <input type="number" name="order" class="form-control" value="{{ $f->order }}" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $f->description }}</textarea>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Image Path</label>
              <input type="text" name="image_path" class="form-control" value="{{ $f->image_path }}">
            </div>
            <div class="form-group">
              <label class="form-label">Upload Replacement Image</label>
              <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>
          </div>
          <label class="checkbox-row">
            <input type="checkbox" name="is_active" value="1" {{ $f->is_active ? 'checked' : '' }}> Tampilkan di Landing Page
          </label>
          <div class="admin-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalEditFacility-{{ $f->id }}')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <!-- MODAL: Add Sanctuary Card -->
  <div class="admin-modal-overlay" id="modalAddFacility">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Sanctuary Portrait Card</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddFacility')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.sanctuary.facilities.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Eyebrow Badge</label>
            <input type="text" name="count_label" class="form-control" placeholder="SKY GARDEN" required>
          </div>
          <div class="form-group">
            <label class="form-label">Card Title</label>
            <input type="text" name="title" class="form-control" placeholder="Botanical Sky Pavilion" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Short Description</label>
          <textarea name="description" class="form-control" placeholder="Deskripsi singkat fasilitas..."></textarea>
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
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddFacility')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Sanctuary Card</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODALS: Edit Transit Milestones -->
  @foreach($transits as $tr)
    <div class="admin-modal-overlay" id="modalEditTransit-{{ $tr->id }}">
      <div class="admin-modal-box">
        <div class="admin-modal-header">
          <div class="admin-modal-title">Edit Transit Route</div>
          <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalEditTransit-{{ $tr->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.sanctuary.transits.update', $tr->id) }}">
          @csrf @method('PUT')
          <div class="grid-3">
            <div class="form-group">
              <label class="form-label">Time Label</label>
              <input type="text" name="mins" class="form-control" value="{{ $tr->mins }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Order</label>
              <input type="number" name="order" class="form-control" value="{{ $tr->order }}" required>
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:10px;">
              <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1" {{ $tr->is_active ? 'checked' : '' }}> Active
              </label>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Destination &amp; Hub</label>
            <input type="text" name="label" class="form-control" value="{{ $tr->label }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Google Maps URL</label>
            <input type="url" name="map_url" class="form-control" value="{{ $tr->map_url }}">
          </div>
          <div class="admin-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalEditTransit-{{ $tr->id }}')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Route</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <!-- MODAL: Add Transit Milestone -->
  <div class="admin-modal-overlay" id="modalAddTransit">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Transit Route Milestone</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddTransit')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.sanctuary.transits.store') }}">
        @csrf
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Time Label</label>
            <input type="text" name="mins" class="form-control" placeholder="10 Mins" required>
          </div>
          <div class="form-group">
            <label class="form-label">Destination Hub</label>
            <input type="text" name="label" class="form-control" placeholder="Bundaran HI • MRT Station" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Google Maps URL</label>
          <input type="url" name="map_url" class="form-control" placeholder="https://www.google.com/maps/...">
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddTransit')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Route</button>
        </div>
      </form>
    </div>
  </div>
@endsection
