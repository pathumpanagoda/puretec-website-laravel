@extends('layouts.admin')

@section('title', 'Edit Partner')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Edit Partner</h1>
  </div>
  <a href="{{ route('admin.partners.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="partner-form" class="admin-form-grid">
    <input type="hidden" name="id" value="{{ $partner->id }}">

    <div class="admin-form-field">
      <label class="input-label">Partner Name</label>
      <input type="text" name="name" class="input-field" value="{{ $partner->name }}" required>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Partner Logo (leave empty to keep current)</label>
      <div class="admin-upload-area" id="upload-trigger">
        <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: var(--accent-gold); opacity: 0.8; margin-bottom: 12px;"></i>
        <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 6px;">Click to replace logo</p>
      </div>
      <input type="file" id="file-input" name="image" accept="image/*" style="display: none;">

      <div class="admin-image-grid" id="preview-grid">
        @if($partner->imageUrl)
          <div class="admin-image-grid-item">
            <img src="{{ asset($partner->imageUrl) }}" alt="{{ $partner->name }}">
            <span class="main-badge">Current</span>
          </div>
        @endif
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Save Changes</button>
      <a href="{{ route('admin.partners.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('partner-form');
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
          <span class="main-badge" style="background:#007bff;color:white;">New Logo</span>
        </div>`;
    }
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';

    try {
      const res = await adminFetch('{{ route("admin.partners.save") }}', {
        method: 'POST',
        body: new FormData(form)
      });
      const data = await res.json();
      if (res.ok && data.success) {
        showToast('Partner updated successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.partners.index") }}', 600);
      } else {
        showToast(data.message || data.error || 'Failed to update partner', 'error');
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
