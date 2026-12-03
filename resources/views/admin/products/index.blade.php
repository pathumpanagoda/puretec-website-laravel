@extends('layouts.admin')

@section('title', 'Admin Products')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Products</h1>
  </div>
  <a href="{{ route('admin.products.create') }}" class="btn btn-gold">
    <i class="fas fa-plus"></i> Add Product
  </a>
</div>

@if($products->isEmpty())
  <div class="admin-empty">
    <i class="fas fa-box" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
    <h3>No products yet</h3>
    <p>Add your first product to get started.</p>
  </div>
@else
  <div style="overflow-x: auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $product)
          <tr>
            <td>
              @if($product->imageUrl)
                <img src="{{ asset($product->imageUrl) }}" alt="{{ $product->name }}" class="admin-table-image">
              @else
                <div class="admin-table-image" style="background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center; border: none;">📦</div>
              @endif
            </td>
            <td style="color: var(--text-primary); font-weight: 500;">{{ $product->name }}</td>
            <td><span class="admin-badge admin-badge-gold">{{ $product->category }}</span></td>
            <td>{{ $product->price ?: '—' }}</td>
            <td>
              <div class="admin-actions">
                <a href="{{ route('admin.products.edit', $product->id) }}" class="admin-edit-btn">Edit</a>
                <button type="button" class="admin-delete-btn" onclick="deleteProduct('{{ $product->id }}')">Delete</button>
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
async function deleteProduct(id) {
  if (!confirm('Are you sure you want to delete this product?')) return;
  try {
    const res = await adminFetch(`{{ url('admin/api/products') }}/${id}`, { method: 'DELETE' });
    if (res.ok) {
      window.location.reload();
    } else {
      const data = await res.json();
      alert(data.error || 'Failed to delete');
    }
  } catch (err) {
    alert('Error deleting product');
  }
}
</script>
@endpush
