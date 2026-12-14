@extends('admin.layout')

@section('title', 'Executive Dashboard')
@section('page_title', 'Executive Overview')

@section('content')
  <div class="grid-4" style="margin-bottom: 24px;">
    <div class="kpi-card">
      <div class="kpi-label">Total Inquiries</div>
      <div class="kpi-value">{{ $stats['totalLeads'] }}</div>
      <div class="kpi-note">{{ $stats['newLeads'] }} new leads waiting follow-up</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-label">Active Residences</div>
      <div class="kpi-value">{{ $stats['activeUnits'] }}</div>
      <div class="kpi-note">{{ $stats['heroSlides'] }} hero slides live in showcase</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-label">Newsletter List</div>
      <div class="kpi-value">{{ $stats['subscribers'] }}</div>
      <div class="kpi-note">Market insights subscribers</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-label">SEO Health Score</div>
      <div class="kpi-value">{{ $seoCompleteness }}%</div>
      <div class="kpi-note"><a href="{{ route('admin.seo') }}" style="color:var(--gold-primary);text-decoration:underline;">Configure SEO &amp; OG Meta &rarr;</a></div>
    </div>
  </div>

  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Recent Private Viewing Leads</div>
          <div class="card-sub">Permintaan konsultasi terbaru dari landing page Demo 2</div>
        </div>
        <a href="{{ route('admin.leads') }}" class="btn btn-outline btn-sm">All Leads &rarr;</a>
      </div>

      @if($recentLeads->isEmpty())
        <p style="color:var(--text-muted);font-size:13px;">Belum ada inquiry yang masuk. Pengajuan melalui formulir Contact / Private Consultation akan otomatis muncul di sini.</p>
      @else
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Client</th>
                <th>Interest</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentLeads as $lead)
                <tr>
                  <td>
                    <strong>{{ $lead->name }}</strong><br>
                    <span style="font-size:11px;color:var(--text-muted);">{{ $lead->phone }}</span>
                  </td>
                  <td>{{ $lead->interest ?: '-' }}</td>
                  <td><span class="badge badge-{{ $lead->status }}">{{ $lead->status }}</span></td>
                  <td style="font-size:12px;color:var(--text-muted);">{{ $lead->created_at->format('d M Y') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">SEO &amp; Technical Indexing Snapshot</div>
          <div class="card-sub">Status meta tag, Open Graph, dan sitemap XML</div>
        </div>
        <a href="{{ route('admin.seo') }}" class="btn btn-primary btn-sm">Edit SEO</a>
      </div>

      <div class="form-group">
        <div class="form-label">Current Meta Title</div>
        <div style="font-size:13px;font-weight:600;color:var(--text-main);">{{ $seoSettings['seo_title'] ?? '-' }}</div>
      </div>
      <div class="form-group">
        <div class="form-label">Meta Description</div>
        <div style="font-size:12px;color:var(--text-muted);line-height:1.5;">{{ $seoSettings['seo_description'] ?? '-' }}</div>
      </div>
      <div class="form-group" style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:0;">
        <a href="{{ route('sitemap') }}" target="_blank" class="btn btn-outline btn-sm">Inspect sitemap.xml &nearr;</a>
        <a href="{{ route('robots') }}" target="_blank" class="btn btn-outline btn-sm">Inspect robots.txt &nearr;</a>
        <a href="/api/landing" target="_blank" class="btn btn-outline btn-sm">JSON /api/landing &nearr;</a>
      </div>
    </div>
  </div>
@endsection
