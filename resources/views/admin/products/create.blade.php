@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Add Product</h1>
  </div>
  <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="product-form" class="admin-form-grid">
    <div class="admin-form-row">
      <div class="admin-form-field">
        <label class="input-label">Product Name</label>
        <input type="text" name="name" class="input-field" placeholder="Enter product name" required>
      </div>
      <div class="admin-form-field">
        <label class="input-label">Category</label>
        <input type="text" name="category" class="input-field" placeholder="e.g. Software, Hardware" value="General">
      </div>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Description</label>
      <textarea name="description" class="input-field" rows="4" placeholder="Describe the product..." required></textarea>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Price (optional)</label>
      <input type="text" name="price" class="input-field" placeholder="e.g. $99 or Contact for pricing">
    </div>

    <div class="admin-form-field">
      <label class="input-label">Product Images</label>
      <div class="admin-upload-area" id="upload-trigger">
        <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: var(--accent-gold); opacity: 0.8; margin-bottom: 12px;"></i>
        <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 6px;" id="upload-text">Click to select images (up to 8)</p>
        <p style="font-size: 0.8rem; color: var(--text-tertiary);">First image will be the main cover</p>
      </div>
      <input type="file" id="file-input" name="files[]" multiple accept="image/*" style="display: none;">

      <div class="admin-image-grid" id="preview-grid"></div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Create Product</button>
      <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('product-form');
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

    try {
      const res = await adminFetch('{{ route("admin.products.save") }}', {
        method: 'POST',
        body: formData
      });
      const data = await res.json();
      if (res.ok && data.success) {
        showToast('Product created successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.products.index") }}', 600);
      } else {
        showToast(data.message || data.error || 'Failed to save product', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Create Product';
      }
    } catch (err) {
      showToast('An error occurred', 'error');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Create Product';
    }
  });
});
</script>
@endpush
