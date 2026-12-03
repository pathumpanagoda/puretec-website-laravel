@extends('layouts.admin')

@section('title', 'Add Product Review')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Add Product Review</h1>
  </div>
  <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="review-form" class="admin-form-grid">
    <div class="admin-form-row">
      <div class="admin-form-field">
        <label class="input-label">Product</label>
        <select name="productId" class="input-field" required>
          <option value="">Select a product</option>
          @foreach($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="admin-form-field">
        <label class="input-label">Customer Name</label>
        <input type="text" name="customerName" class="input-field" placeholder="Enter customer name" required>
      </div>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Rating</label>
      <select name="rating" class="input-field">
        <option value="5">5 Stars - Excellent</option>
        <option value="4">4 Stars - Very Good</option>
        <option value="3">3 Stars - Good</option>
        <option value="2">2 Stars - Fair</option>
        <option value="1">1 Star - Poor</option>
      </select>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Comment</label>
      <textarea name="comment" class="input-field" rows="4" placeholder="Write the review comment..." required></textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Create Review</button>
      <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('review-form');
  const submitBtn = document.getElementById('submit-btn');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';

    try {
      const res = await adminFetch('{{ route("admin.reviews.save") }}', {
        method: 'POST',
        body: new FormData(form)
      });
      const data = await res.json();
      if (res.ok && data.success) {
        showToast('Review created successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.reviews.index") }}', 600);
      } else {
        showToast(data.message || data.error || 'Failed to save review', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Create Review';
      }
    } catch (err) {
      showToast('An error occurred', 'error');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Create Review';
    }
  });
});
</script>
@endpush
