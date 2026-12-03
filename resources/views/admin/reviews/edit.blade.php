@extends('layouts.admin')

@section('title', 'Edit Product Review')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Edit Product Review</h1>
  </div>
  <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="review-form" class="admin-form-grid">
    <input type="hidden" name="id" value="{{ $review->id }}">

    <div class="admin-form-row">
      <div class="admin-form-field">
        <label class="input-label">Product</label>
        <select name="productId" class="input-field" required>
          @foreach($products as $product)
            <option value="{{ $product->id }}" {{ $review->productId === $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="admin-form-field">
        <label class="input-label">Customer Name</label>
        <input type="text" name="customerName" class="input-field" value="{{ $review->customerName }}" required>
      </div>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Rating</label>
      <select name="rating" class="input-field">
        @for($i = 5; $i >= 1; $i--)
          <option value="{{ $i }}" {{ (int) $review->rating === $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
        @endfor
      </select>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Comment</label>
      <textarea name="comment" class="input-field" rows="4" required>{{ $review->comment }}</textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Save Changes</button>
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
        showToast('Review updated successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.reviews.index") }}', 600);
      } else {
        showToast(data.message || data.error || 'Failed to update review', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Changes';
      }
    } catch (err) {
      showToast('An error occurred', 'error');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Save Changes';
    }
  });
});
</script>
@endpush
