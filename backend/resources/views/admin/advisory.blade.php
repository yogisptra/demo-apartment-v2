@extends('admin.layout')

@section('title', 'Advisory & Partners')
@section('page_title', 'Personal Advisory, JV Developers & Global Consortium')

@section('content')
  <!-- Table 1: Advisory Pillars -->
  <div class="card">
    <div class="card-header" style="flex-wrap:wrap;">
      <div>
        <div class="card-title">Personal Acquisition &amp; Advisory Pillars ({{ $pillars->count() }})</div>
        <div class="card-sub">4 pilar layanan personal pada section dark obsidian Colossus</div>
      </div>
      <div class="toolbar-actions">
        <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalAdvisoryCopy')">Edit Section Copy</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddPillar')">+ Add Pillar</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Icon</th>
            <th>Pillar Title</th>
            <th>Description</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pillars as $p)
            <tr>
              <td>#{{ $p->order }}</td>
              <td><span class="badge badge-scheduled">{{ $p->icon }}</span></td>
              <td><strong>{{ $p->title }}</strong></td>
              <td style="font-size:12px;color:var(--text-muted);max-width:420px;">{{ \Illuminate\Support\Str::limit($p->description, 110) }}</td>
              <td>
                <span class="badge {{ $p->is_active ? 'badge-active' : 'badge-muted' }}">
                  {{ $p->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td class="td-actions">
                <div class="action-group">
                  <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalEditPillar-{{ $p->id }}')">Edit</button>
                  <form method="POST" action="{{ route('admin.advisory.pillars.destroy', $p->id) }}" onsubmit="return confirm('Hapus pilar ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);">Belum ada pilar advisory.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Table 2 & 3 Side by Side -->
  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Joint Venture Developers ({{ $partners->count() }})</div>
          <div class="card-sub">Mitsubishi Estate, Taspen Properti, Benhil</div>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddPartner')">+ Add Partner</button>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Logo</th>
              <th>Developer &amp; Role</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($partners as $dp)
              <tr>
                <td>
                  <img src="{{ $dp->logo_path }}" style="height:28px;max-width:90px;object-fit:contain;background:#fff;padding:4px 6px;border-radius:4px;" alt="{{ $dp->name }}">
                </td>
                <td>
                  <strong>{{ $dp->name }}</strong><br>
                  <span style="font-size:11px;color:var(--text-muted);">{{ $dp->role }}</span>
                </td>
                <td class="td-actions">
                  <form method="POST" action="{{ route('admin.advisory.partners.destroy', $dp->id) }}" onsubmit="return confirm('Hapus partner ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Global Design Consortium ({{ $consultants->count() }})</div>
          <div class="card-sub">NBBJ, ARUP, Super Potato, TROP, Surbana Jurong</div>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAdminModal('modalAddConsultant')">+ Add Firm</button>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Order</th>
              <th>Firm &amp; Country</th>
              <th>Discipline</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($consultants as $c)
              <tr>
                <td>#{{ $c->order }}</td>
                <td><strong>{{ $c->name }}</strong></td>
                <td style="font-size:12px;color:var(--text-muted);">{{ $c->role }}</td>
                <td class="td-actions">
                  <div class="action-group">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalEditConsultant-{{ $c->id }}')">Edit</button>
                    <form method="POST" action="{{ route('admin.advisory.consultants.destroy', $c->id) }}" onsubmit="return confirm('Hapus item ini?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Del</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- MODAL: Advisory Section Copy -->
  <div class="admin-modal-overlay" id="modalAdvisoryCopy">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">Edit Advisory Header Copy</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAdvisoryCopy')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.advisory.copy') }}">
        @csrf
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Eyebrow</label>
            <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $advisorySection?->eyebrow) }}">
          </div>
          <div class="form-group">
            <label class="form-label">CTA Button Label</label>
            <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $advisorySection?->cta_text) }}">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $advisorySection?->title) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Italic Word</label>
            <input type="text" name="italic_part" class="form-control" value="{{ old('italic_part', $advisorySection?->italic_part) }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Editorial Description</label>
          <textarea name="subtitle" class="form-control">{{ old('subtitle', $advisorySection?->subtitle) }}</textarea>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAdvisoryCopy')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Header Copy</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODALS: Edit & Add Pillar -->
  @foreach($pillars as $p)
    <div class="admin-modal-overlay" id="modalEditPillar-{{ $p->id }}">
      <div class="admin-modal-box">
        <div class="admin-modal-header">
          <div class="admin-modal-title">Edit Advisory Pillar</div>
          <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalEditPillar-{{ $p->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.advisory.pillars.update', $p->id) }}">
          @csrf @method('PUT')
          <div class="grid-3">
            <div class="form-group">
              <label class="form-label">Icon</label>
              <select name="icon" class="form-select">
                @foreach(['key', 'trend', 'landmark', 'chart'] as $ic)
                  <option value="{{ $ic }}" {{ $p->icon === $ic ? 'selected' : '' }}>{{ ucfirst($ic) }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Order</label>
              <input type="number" name="order" class="form-control" value="{{ $p->order }}" required>
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:10px;">
              <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1" {{ $p->is_active ? 'checked' : '' }}> Active
              </label>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Pillar Title</label>
            <input type="text" name="title" class="form-control" value="{{ $p->title }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required>{{ $p->description }}</textarea>
          </div>
          <div class="admin-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalEditPillar-{{ $p->id }}')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Pillar</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <div class="admin-modal-overlay" id="modalAddPillar">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Advisory Pillar</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddPillar')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.advisory.pillars.store') }}">
        @csrf
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Icon</label>
            <select name="icon" class="form-select">
              <option value="key">Key</option>
              <option value="trend">Trend</option>
              <option value="landmark">Landmark</option>
              <option value="chart">Chart</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="Private Acquisitions" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" placeholder="Deskripsi layanan..." required></textarea>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddPillar')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Pillar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: Add Developer Partner -->
  <div class="admin-modal-overlay" id="modalAddPartner">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Developer Partner</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddPartner')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.advisory.partners.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Developer Name</label>
          <input type="text" name="name" class="form-control" placeholder="Mitsubishi Estate" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <input type="text" name="role" class="form-control" placeholder="Joint Venture Lead Developer">
        </div>
        <div class="form-group">
          <label class="form-label">Upload Logo SVG/PNG</label>
          <input type="file" name="logo_file" class="form-control" accept="image/*,.svg">
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddPartner')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Partner</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODALS: Edit & Add Consortium -->
  @foreach($consultants as $c)
    <div class="admin-modal-overlay" id="modalEditConsultant-{{ $c->id }}">
      <div class="admin-modal-box">
        <div class="admin-modal-header">
          <div class="admin-modal-title">Edit Consortium Firm</div>
          <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalEditConsultant-{{ $c->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.advisory.consultants.update', $c->id) }}">
          @csrf @method('PUT')
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Firm &amp; Country</label>
              <input type="text" name="name" class="form-control" value="{{ $c->name }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Discipline</label>
              <input type="text" name="role" class="form-control" value="{{ $c->role }}" required>
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Order</label>
              <input type="number" name="order" class="form-control" value="{{ $c->order }}" required>
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:10px;">
              <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1" {{ $c->is_active ? 'checked' : '' }}> Active
              </label>
            </div>
          </div>
          <div class="admin-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalEditConsultant-{{ $c->id }}')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Firm</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <div class="admin-modal-overlay" id="modalAddConsultant">
    <div class="admin-modal-box">
      <div class="admin-modal-header">
        <div class="admin-modal-title">+ Add Global Consortium Firm</div>
        <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalAddConsultant')">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.advisory.consultants.store') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Firm &amp; Country</label>
          <input type="text" name="name" class="form-control" placeholder="NBBJ, USA" required>
        </div>
        <div class="form-group">
          <label class="form-label">Discipline</label>
          <input type="text" name="role" class="form-control" placeholder="Main Architect" required>
        </div>
        <div class="admin-modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalAddConsultant')">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Firm</button>
        </div>
      </form>
    </div>
  </div>
@endsection
