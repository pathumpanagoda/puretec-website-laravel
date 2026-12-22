@extends('layouts.admin')

@section('title', 'Add Free Service')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Add Free Service</h1>
  </div>
  <a href="{{ route('admin.free-services.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="service-form" class="admin-form-grid">
    <div class="admin-form-row">
      <div class="admin-form-field">
        <label class="input-label">Service Title</label>
        <input type="text" name="title" class="input-field" placeholder="Enter service title" required>
      </div>
      <div class="admin-form-field">
        <label class="input-label">Icon (Emoji, Optional)</label>
        <input type="text" name="icon" class="input-field" placeholder="e.g. ⚡, 🚀, 💻 (optional)">
      </div>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Description</label>
      <textarea name="description" class="input-field" rows="4" placeholder="Describe the free service..." required></textarea>
    </div>

    @include('admin.free-services._download-field')

    <div class="admin-form-field">
      <label class="input-label">Service Images</label>
      <div class="admin-upload-area" id="upload-trigger">
        <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: var(--accent-gold); opacity: 0.8; margin-bottom: 12px;"></i>
        <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 6px;">Click to select images (up to 8)</p>
        <p style="font-size: 0.8rem; color: var(--text-tertiary);">First image will be the main cover</p>
      </div>
      <input type="file" id="file-input" name="files[]" multiple accept="image/*" style="display: none;">

      <div class="admin-image-grid" id="preview-grid"></div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Create Service</button>
      <a href="{{ route('admin.free-services.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('service-form');
  const fileInput = document.getElementById('file-input');
  const uploadTrigger = document.getElementById('upload-trigger');
  const previewGrid = document.getElementById('preview-grid');
  const submitBtn = document.getElementById('submit-btn');

  let selectedFiles = [];

  uploadTrigger.addEventListener('click', () => fileInput.click());

  fileInput.addEventListener('change', (e) => {
    const files = Array.from(e.target.files);
    if (selectedFiles.length + files.length > 8) {
      showToast('Maximum 8 images allowed', 'error');
      return;
    }
    selectedFiles = [...selectedFiles, ...files];
    updatePreviews();
    fileInput.value = '';
  });

  function updatePreviews() {
    previewGrid.innerHTML = '';
    selectedFiles.forEach((file, index) => {
      const src = URL.createObjectURL(file);
      const div = document.createElement('div');
      div.className = 'admin-image-grid-item';
      div.innerHTML = `
        <img src="${src}" alt="Preview">
        <button type="button" class="remove-btn" onclick="removeFile(${index})"><i class="fas fa-times"></i></button>
        ${index === 0 ? '<span class="main-badge">Main Image</span>' : ''}
      `;
      previewGrid.appendChild(div);
    });
  }

  window.removeFile = (index) => {
    selectedFiles.splice(index, 1);
    updatePreviews();
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';

    const formData = new FormData(form);
    formData.delete('files[]');
    selectedFiles.forEach(file => formData.append('files[]', file));
    formData.delete('app_file');
    const selectedAppFile = window.getSelectedAppFile ? window.getSelectedAppFile() : null;
    if (selectedAppFile) {
      formData.append('app_file', selectedAppFile);
    }

    try {
      const res = await adminFetch('{{ route("admin.free-services.save") }}', {
        method: 'POST',
        body: formData
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.success) {
        showToast('Service created successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.free-services.index") }}', 600);
      } else {
        const msg = data.message || data.error || (res.status === 413 ? 'Uploaded file exceeds server size limit' : 'Failed to save service');
        showToast(msg, 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Create Service';
      }
    } catch (err) {
      showToast('An error occurred', 'error');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Create Service';
    }
  });
});
</script>
@endpush
