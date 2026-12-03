@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Edit Product</h1>
  </div>
  <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">← Back</a>
</div>

<div class="admin-form-card">
  <form id="product-form" class="admin-form-grid">
    <input type="hidden" name="id" value="{{ $product->id }}">

    <div class="admin-form-row">
      <div class="admin-form-field">
        <label class="input-label">Product Name</label>
        <input type="text" name="name" class="input-field" value="{{ $product->name }}" required>
      </div>
      <div class="admin-form-field">
        <label class="input-label">Category</label>
        <input type="text" name="category" class="input-field" value="{{ $product->category }}">
      </div>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Description</label>
      <textarea name="description" class="input-field" rows="4" required>{{ $product->description }}</textarea>
    </div>

    <div class="admin-form-field">
      <label class="input-label">Price (optional)</label>
      <input type="text" name="price" class="input-field" value="{{ $product->price }}">
    </div>

    <div class="admin-form-field">
      <label class="input-label">Append New Images</label>
      <div class="admin-upload-area" id="upload-trigger">
        <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: var(--accent-gold); opacity: 0.8; margin-bottom: 12px;"></i>
        <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 6px;">Click to select new images</p>
        <p style="font-size: 0.8rem; color: var(--text-tertiary);">Note: Selecting a new image as the first one will replace the current main cover. Other selected images will be appended.</p>
      </div>
      <input type="file" id="file-input" name="files[]" multiple accept="image/*" style="display: none;">

      <div class="admin-image-grid" id="preview-grid" style="margin-bottom: 16px;"></div>

      <label class="input-label" style="margin-top: 24px; border-top: 1px solid var(--border-primary); padding-top: 16px;">Existing Images</label>
      <div class="admin-image-grid">
        @if($product->imageUrl)
          <div class="admin-image-grid-item">
            <img src="{{ asset($product->imageUrl) }}" alt="Main Image">
            <span class="main-badge">Main Image</span>
          </div>
        @endif

        @foreach($product->images as $img)
          <div class="admin-image-grid-item">
            <img src="{{ asset($img->imageUrl) }}" alt="Gallery Image">
          </div>
        @endforeach
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn btn-gold" id="submit-btn">Save Changes</button>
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
        ${index === 0 ? '<span class="main-badge" style="background:#007bff;color:white;">New Main Image</span>' : '<span class="main-badge" style="background:#28a745;color:white;">New Appended</span>'}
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
        showToast('Product updated successfully!', 'success');
        setTimeout(() => window.location.href = '{{ route("admin.products.index") }}', 600);
      } else {
        showToast(data.message || data.error || 'Failed to update product', 'error');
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
