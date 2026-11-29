@extends('admin.layouts.admin')

@section('title', 'Edit Google Review')
@section('page_title', 'Edit Google Review')

@section('content')

<div class="card" style="max-width:820px;">
  <div class="card-header">
    <div>
      <h2 class="card-title">Edit Google Review: {{ $review->author_name }}</h2>
      <p style="font-size:13px;color:#64748b;margin-top:2px;">Update review text, badge, or display order</p>
    </div>
    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline">← Back to Reviews</a>
  </div>

  <form action="{{ route('admin.reviews.update', $review) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-grid-2">
      <div class="form-group">
        <label for="author_name" class="form-label">Candidate / Reviewer Name *</label>
        <input type="text" id="author_name" name="author_name" class="form-control" value="{{ old('author_name', $review->author_name) }}" required>
        @error('author_name')
          <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="rating" class="form-label">Star Rating *</label>
        <select id="rating" name="rating" class="form-control" required>
          <option value="5" {{ old('rating', $review->rating) == 5 ? 'selected' : '' }}>★★★★★ (5 Stars - Excellent)</option>
          <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>★★★★☆ (4 Stars - Very Good)</option>
          <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>★★★☆☆ (3 Stars)</option>
        </select>
        @error('rating')
          <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
        @enderror
      </div>
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="badge" class="form-label">Service / Pathway Badge</label>
        <input type="text" id="badge" name="badge" class="form-control" value="{{ old('badge', $review->badge) }}" placeholder="e.g. Germany Public University or UK Student Visa">
        <small style="color:#64748b;font-size:11.5px;">Shown at the top of the review card</small>
        @error('badge')
          <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="location_tag" class="form-label">Location / Candidate Tag</label>
        <input type="text" id="location_tag" name="location_tag" class="form-control" value="{{ old('location_tag', $review->location_tag) }}" placeholder="e.g. Aluva Candidate • Verified Feedback">
        <small style="color:#64748b;font-size:11.5px;">Shown below the candidate's name</small>
        @error('location_tag')
          <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
        @enderror
      </div>
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="review_date" class="form-label">Review Date / Timeframe</label>
        <input type="text" id="review_date" name="review_date" class="form-control" value="{{ old('review_date', $review->review_date) }}" placeholder="e.g. 2 weeks ago or October 2026">
        @error('review_date')
          <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="display_order" class="form-label">Display Order</label>
        <input type="number" id="display_order" name="display_order" class="form-control" value="{{ old('display_order', $review->display_order) }}" min="0">
        <small style="color:#64748b;font-size:11.5px;">Lower numbers appear first in the review carousel</small>
        @error('display_order')
          <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
        @enderror
      </div>
    </div>

    <div class="form-group">
      <label for="google_review_url" class="form-label">Direct Google Maps Review Link (Optional)</label>
      <input type="url" id="google_review_url" name="google_review_url" class="form-control" value="{{ old('google_review_url', $review->google_review_url) }}" placeholder="https://maps.google.com/...">
      <small style="color:#64748b;font-size:11.5px;">Optional link to the specific review on Google Maps</small>
      @error('google_review_url')
        <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group">
      <label for="review_text" class="form-label">Review Text *</label>
      <textarea id="review_text" name="review_text" class="form-control" rows="5" required>{{ old('review_text', $review->review_text) }}</textarea>
      @error('review_text')
        <span style="color:#ef4444;font-size:12px;">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group" style="margin-top:10px;">
      <label style="display:inline-flex;align-items:center;gap:8px;font-weight:600;font-size:13.5px;cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $review->is_active) ? 'checked' : '' }} style="width:17px;height:17px;accent-color:var(--primary);">
        <span>Publish this review actively on the website</span>
      </label>
    </div>

    <div style="display:flex;gap:12px;margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
      <button type="submit" class="btn btn-primary">Update Google Review</button>
      <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline">Cancel</a>
    </div>

  </form>
</div>

@endsection
