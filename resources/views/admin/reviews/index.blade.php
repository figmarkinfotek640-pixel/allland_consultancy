@extends('admin.layouts.admin')

@section('title', 'Google Reviews Management')
@section('page_title', 'Google Reviews Module')

@section('content')

<!-- Metric Summary Cards -->
<div class="admin-metrics-grid" style="margin-bottom:24px;">
  <div class="card" style="padding:18px 20px;margin-bottom:0;display:flex;align-items:center;gap:16px;">
    <div style="width:46px;height:46px;border-radius:12px;background:#F0F9FF;color:#0284C7;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
      ⭐
    </div>
    <div>
      <div style="font-size:12px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;">Total Curated</div>
      <div style="font-size:24px;font-weight:800;color:#1E293B;line-height:1.2;">{{ $totalCount }}</div>
    </div>
  </div>

  <div class="card" style="padding:18px 20px;margin-bottom:0;display:flex;align-items:center;gap:16px;">
    <div style="width:46px;height:46px;border-radius:12px;background:#ECFDF5;color:#059669;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
      ✅
    </div>
    <div>
      <div style="font-size:12px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;">Active On Site</div>
      <div style="font-size:24px;font-weight:800;color:#059669;line-height:1.2;">{{ $activeCount }}</div>
    </div>
  </div>

  <div class="card" style="padding:18px 20px;margin-bottom:0;display:flex;align-items:center;gap:16px;">
    <div style="width:46px;height:46px;border-radius:12px;background:#FFFBEB;color:#D97706;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
      🌟
    </div>
    <div>
      <div style="font-size:12px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;">5-Star Rated</div>
      <div style="font-size:24px;font-weight:800;color:#D97706;line-height:1.2;">{{ $fiveStarCount }}</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:14px;">
    <div>
      <h2 class="card-title">Verified Google Reviews</h2>
      <p style="font-size:13px;color:#64748b;margin-top:2px;">Add, edit, reorder, or toggle candidate reviews displayed on the Homepage &amp; About Us page</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
      <form action="{{ route('admin.reviews.sync') }}" method="POST" style="display:inline;" onsubmit="return confirm('Fetch latest candidate reviews directly from Google Places API?');">
        @csrf
        <button type="submit" class="btn btn-outline" style="font-size:12.5px;color:#0580C1;border-color:rgba(5,128,193,0.3);background:#F0F9FF;">
          ⚡ Sync from Google
        </button>
      </form>
      <a href="https://maps.google.com/?q=All+Land+Consultancy+Aluva" target="_blank" rel="noopener" class="btn btn-outline" style="font-size:12.5px;">
        View Live on Google Maps ↗
      </a>
      <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary">+ Add New Google Review</a>
    </div>
  </div>

  <!-- Filter & Search Bar -->
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border);">
    <div class="admin-filter-bar">
      <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline' }}">All ({{ $totalCount }})</a>
      <a href="{{ route('admin.reviews.index', ['status' => 'active']) }}" class="btn btn-sm {{ request('status') === 'active' ? 'btn-primary' : 'btn-outline' }}">Active ({{ $activeCount }})</a>
      <a href="{{ route('admin.reviews.index', ['status' => 'inactive']) }}" class="btn btn-sm {{ request('status') === 'inactive' ? 'btn-primary' : 'btn-outline' }}">Inactive ({{ $totalCount - $activeCount }})</a>
    </div>

    <form method="GET" action="{{ route('admin.reviews.index') }}" style="display:flex;gap:8px;">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <input type="text" name="search" class="form-control" style="padding:6px 12px;font-size:13px;width:220px;" placeholder="Search candidate, text, or badge..." value="{{ request('search') }}">
      <button type="submit" class="btn btn-outline btn-sm">Search</button>
      @if(request('search'))
        <a href="{{ route('admin.reviews.index', request('status') ? ['status' => request('status')] : []) }}" class="btn btn-outline btn-sm" title="Clear search">✕</a>
      @endif
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Candidate</th>
          <th style="width:110px;">Rating</th>
          <th>Review Content</th>
          <th>Pathway / Badge</th>
          <th>Location / Date</th>
          <th style="width:90px;text-align:center;">Status</th>
          <th style="width:130px;text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($reviews as $rev)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:34px;height:34px;border-radius:50%;background:#0580C1;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex-shrink:0;">
                  {{ $rev->initial }}
                </div>
                <div>
                  <div style="font-weight:700;color:var(--dark);">{{ $rev->author_name }}</div>
                  <span style="font-size:11px;color:#10B981;font-weight:600;">✓ Google Verified</span>
                </div>
              </div>
            </td>
            <td>
              <span style="color:#F59E0B;letter-spacing:1px;font-size:14px;">
                {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
              </span>
            </td>
            <td>
              <div style="max-width:320px;font-size:13px;color:#475569;line-height:1.45;">
                {{ Str::limit($rev->review_text, 110) }}
              </div>
            </td>
            <td>
              @if($rev->badge)
                <span class="badge badge-info" style="font-size:11px;">{{ $rev->badge }}</span>
              @else
                <span style="color:#94a3b8;font-size:12px;">—</span>
              @endif
            </td>
            <td>
              <div style="font-size:12px;color:var(--dark);">{{ $rev->location_tag ?: 'Verified Candidate' }}</div>
              <div style="font-size:11px;color:#94a3b8;">{{ $rev->review_date ?: 'Recent' }}</div>
            </td>
            <td style="text-align:center;">
              <form action="{{ route('admin.reviews.toggle', $rev) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <button type="submit" class="badge {{ $rev->is_active ? 'badge-success' : 'badge-warning' }}" style="cursor:pointer;border:none;background:{{ $rev->is_active ? '#DCFCE7' : '#F1F5F9' }};color:{{ $rev->is_active ? '#166534' : '#64748B' }};" title="Click to toggle status">
                  {{ $rev->is_active ? 'Active' : 'Inactive' }}
                </button>
              </form>
            </td>
            <td style="text-align:right;">
              <div style="display:inline-flex;gap:6px;">
                <a href="{{ route('admin.reviews.edit', $rev) }}" class="btn btn-outline btn-sm">Edit</a>
                <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?');" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:rgba(239,68,68,0.3);">Del</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" style="text-align:center;padding:36px;color:#64748B;">
              No Google reviews found matching your filter. Click "+ Add New Google Review" to create one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($reviews->hasPages())
    <div style="margin-top:20px;padding-top:14px;border-top:1px solid var(--border);">
      {{ $reviews->links() }}
    </div>
  @endif
</div>

@endsection
