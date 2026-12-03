@extends('layouts.admin')

@section('title', 'Edit Customer Feedback')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Edit Customer Feedback</h1>
  </div>
  <a href="{{ route('admin.feedbacks.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="feedback-form" class="admin-form-grid">
    <input type="hidden" name="id" value="{{ $feedback->id }}">

    <div class="admin-form-row">
      <div class="admin-form-field">
        <label class="input-label">Customer Name</label>
        <input type="text" name="customerName" class="input-field" value="{{ $feedback->customerName }}" required>
      </div>
      <div class="admin-form-field">
        <label class="input-label">Company (optional)</label>
        <input type="text" name="company" class="input-field" value="{{ $feedback->company }}">
      </div>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Rating</label>
      <select name="rating" class="input-field">
        @for($i = 5; $i >= 1; $i--)
          <option value="{{ $i }}" {{ (int) $feedback->rating === $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
        @endfor
      </select>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Feedback</label>
      <textarea name="feedback" class="input-field" rows="4" required>{{ $feedback->feedback }}</textarea>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Customer Avatar (leave empty to keep current)</label>
      <div class="admin-upload-area" id="upload-trigger">
        <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: var(--accent-gold); opacity: 0.8; margin-bottom: 12px;"></i>
        <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 6px;">Click to replace avatar</p>
      </div>
      <input type="file" id="file-input" name="file" accept="image/*" style="display: none;">

      <div class="admin-image-grid" id="preview-grid">
        @if($feedback->imageUrl)
          <div class="admin-image-grid-item">
            <img src="{{ asset($feedback->imageUrl) }}" alt="{{ $feedback->customerName }}">
            <span class="main-badge">Current</span>
          </div>
        @endif
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Save Changes</button>
      <a href="{{ route('admin.feedbacks.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('feedback-form');
  const fileInput = document.getElementById('file-input');
  const uploadTrigger = document.getElementById('upload-trigger');
  const previewGrid = document.getElementById('preview-grid');
  const submitBtn = document.getElementById('submit-btn');

  uploadTrigger.addEventListener('click', () => fileInput.click());

  fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
      previewGrid.innerHTML = `
        <div class="admin-image-grid-item">
          <img src="${URL.createObjectURL(file)}" alt="Preview">
          <span class="main-badge" style="background:#007bff;color:white;">New Avatar</span>
        </div>`;
    }
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';

    try {
      const res = await adminFetch('{{ route("admin.feedbacks.save") }}', {
        method: 'POST',
        body: new FormData(form)
      });
      const data = await res.json();
      if (res.ok && data.success) {
        showToast('Feedback updated successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.feedbacks.index") }}', 600);
      } else {
        showToast(data.message || data.error || 'Failed to update feedback', 'error');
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
