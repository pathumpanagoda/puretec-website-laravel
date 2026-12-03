@extends('layouts.admin')

@section('title', 'Admin Product Reviews')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Product Reviews</h1>
  </div>
  <a href="{{ route('admin.reviews.create') }}" class="btn btn-gold">
    <i class="fas fa-plus"></i> Add Review
  </a>
</div>

@if($reviews->isEmpty())
  <div class="admin-empty">
    <i class="fas fa-star-half-alt" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
    <h3>No reviews yet</h3>
    <p>Product reviews submitted by customers or added manually will appear here.</p>
  </div>
@else
  <div style="overflow-x: auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Customer</th>
          <th>Rating</th>
          <th>Comment</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($reviews as $review)
          <tr>
            <td style="color: var(--accent-gold); font-weight: 500;">{{ $review->product?->name ?? 'Unknown' }}</td>
            <td style="color: var(--text-primary); font-weight: 500;">{{ $review->customerName }}</td>
            <td>{!! star_rating_html($review->rating) !!}</td>
            <td style="max-width: 300px;">{{ \Illuminate\Support\Str::limit($review->comment, 80) }}</td>
            <td><span style="font-size: 0.85rem;">{{ $review->createdAt->format('M d, Y') }}</span></td>
            <td>
              <div class="admin-actions">
                <a href="{{ route('admin.reviews.edit', $review->id) }}" class="admin-edit-btn">Edit</a>
                <button type="button" class="admin-delete-btn" onclick="deleteReview('{{ $review->id }}')">Delete</button>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif
@endsection

@push('scripts')
<script>
async function deleteReview(id) {
  if (!confirm('Are you sure you want to delete this review?')) return;
  try {
    const res = await adminFetch(`{{ url('admin/api/reviews') }}/${id}`, { method: 'DELETE' });
    if (res.ok) {
      window.location.reload();
    } else {
      const data = await res.json();
      alert(data.error || 'Failed to delete');
    }
  } catch (err) {
    alert('Error deleting review');
  }
}
</script>
@endpush
