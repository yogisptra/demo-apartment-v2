@extends('admin.layout')

@section('title', 'Newsletter List')
@section('page_title', 'Market Insights Newsletter Subscribers')

@section('content')
  <div class="card">
    <div class="card-header" style="flex-wrap:wrap;">
      <div>
        <div class="card-title">Registered Subscribers ({{ $subscribers->total() }})</div>
        <div class="card-sub">Daftar email pelanggan Market Insights dari Footer landing page</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <form method="GET" action="{{ route('admin.subscribers') }}" style="display:flex;gap:8px;">
          <input type="text" name="q" class="form-control" style="width:220px;" placeholder="Cari email..." value="{{ $search }}">
          <button type="submit" class="btn btn-outline btn-sm">Search</button>
        </form>
        <a href="{{ route('admin.subscribers.export') }}" class="btn btn-primary btn-sm">Export CSV</a>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Email Address</th>
            <th>Subscribed Date</th>
            <th style="text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($subscribers as $sub)
            <tr>
              <td>{{ $sub->id }}</td>
              <td><strong>{{ $sub->email }}</strong></td>
              <td style="font-size:12px;color:var(--text-muted);">{{ $sub->created_at->format('d M Y H:i') }}</td>
              <td class="td-actions">
                <form method="POST" action="{{ route('admin.subscribers.destroy', $sub->id) }}" onsubmit="return confirm('Hapus email ini dari daftar?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Del</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--text-muted);">Belum ada subscriber newsletter yang terdaftar.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $subscribers->links() }}</div>
  </div>
@endsection
