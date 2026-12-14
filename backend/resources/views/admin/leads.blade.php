@extends('admin.layout')

@section('title', 'Leads & Inquiries')
@section('page_title', 'Private Viewing Leads & CRM')

@section('content')
  <div class="card">
    <div class="card-header" style="flex-wrap:wrap;">
      <div>
        <div class="card-title">All Private Consultation Inquiries ({{ $leads->total() }})</div>
        <div class="card-sub">Kelola prospek dari form Schedule Private Viewing &amp; modal unit detail</div>
      </div>
      <div class="toolbar-actions">
        <form method="GET" action="{{ route('admin.leads') }}" class="toolbar-actions">
          <select name="status" class="form-select" style="width:140px;" onchange="this.form.submit()">
            <option value="all">All Status</option>
            @foreach(['new', 'contacted', 'scheduled', 'closed', 'cancelled'] as $st)
              <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
          </select>
          <input type="text" name="q" class="form-control" style="width:185px;" placeholder="Cari nama / HP..." value="{{ $search }}">
          <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.leads.export') }}" class="btn btn-primary btn-sm">Export CSV</a>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Client</th>
            <th>Contact</th>
            <th>Unit Interest</th>
            <th>Schedule</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Submitted</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($leads as $lead)
            <tr>
              <td><strong>{{ $lead->name }}</strong></td>
              <td style="font-size:12px;">
                <span style="color:var(--gold-primary);">{{ $lead->phone }}</span>
                @if($lead->email)<br><span style="color:var(--text-muted);">{{ $lead->email }}</span>@endif
              </td>
              <td>{{ $lead->interest ?: '-' }}</td>
              <td style="font-size:12px;">{{ $lead->preferred_schedule ?: 'Flexible' }}</td>
              <td><span class="badge badge-{{ $lead->status }}">{{ $lead->status }}</span></td>
              <td style="font-size:12px;color:var(--text-muted);max-width:200px;">{{ $lead->notes ? \Illuminate\Support\Str::limit($lead->notes, 45) : '-' }}</td>
              <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">{{ $lead->created_at->format('d M Y H:i') }}</td>
              <td class="td-actions">
                <div class="action-group">
                  <button type="button" class="btn btn-outline btn-sm" onclick="openAdminModal('modalEditLead-{{ $lead->id }}')">Update</button>
                  <form method="POST" action="{{ route('admin.leads.destroy', $lead->id) }}" onsubmit="return confirm('Hapus lead ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Del</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" style="text-align:center;color:var(--text-muted);">Belum ada data lead untuk filter saat ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $leads->links() }}</div>
  </div>

  @foreach($leads as $lead)
    <div class="admin-modal-overlay" id="modalEditLead-{{ $lead->id }}">
      <div class="admin-modal-box">
        <div class="admin-modal-header">
          <div class="admin-modal-title">Follow-Up Lead: {{ $lead->name }}</div>
          <button type="button" class="admin-modal-close" onclick="closeAdminModal('modalEditLead-{{ $lead->id }}')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.leads.update', $lead->id) }}">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Phone / Interest</label>
            <div style="font-size:13px;color:var(--text-muted);">{{ $lead->phone }} &bull; {{ $lead->interest ?: 'General' }} &bull; {{ $lead->preferred_schedule ?: 'Flexible' }}</div>
          </div>
          <div class="form-group">
            <label class="form-label">Lead Status</label>
            <select name="status" class="form-select">
              @foreach(['new', 'contacted', 'scheduled', 'closed', 'cancelled'] as $st)
                <option value="{{ $st }}" {{ $lead->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Internal Advisory Notes</label>
            <textarea name="notes" class="form-control" placeholder="Catatan hasil call / jadwal show unit...">{{ $lead->notes }}</textarea>
          </div>
          <div class="admin-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeAdminModal('modalEditLead-{{ $lead->id }}')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Follow-Up</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach
@endsection
