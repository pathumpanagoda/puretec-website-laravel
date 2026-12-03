@extends('layouts.admin')

@section('title', 'Admin Partners')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Partners</h1>
  </div>
  <a href="{{ route('admin.partners.create') }}" class="btn btn-gold">
    <i class="fas fa-plus"></i> Add Partner
  </a>
</div>

@if($partners->isEmpty())
  <div class="admin-empty">
    <i class="fas fa-handshake" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
    <h3>No partners yet</h3>
    <p>Add your first partner logo to display in the marquee.</p>
  </div>
@else
  <div style="overflow-x: auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Logo</th>
          <th>Partner Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($partners as $partner)
          <tr>
            <td>
              <img src="{{ asset($partner->imageUrl) }}" alt="{{ $partner->name }}" class="admin-table-image" style="object-fit: contain; background: #fff; padding: 4px;">
            </td>
            <td style="color: var(--text-primary); font-weight: 500;">{{ $partner->name }}</td>
            <td>
              <div class="admin-actions">
                <a href="{{ route('admin.partners.edit', $partner->id) }}" class="admin-edit-btn">Edit</a>
                <button type="button" class="admin-delete-btn" onclick="deletePartner('{{ $partner->id }}')">Delete</button>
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
async function deletePartner(id) {
  if (!confirm('Are you sure you want to delete this partner?')) return;
  try {
    const res = await adminFetch(`{{ url('admin/api/partners') }}/${id}`, { method: 'DELETE' });
    if (res.ok) {
      window.location.reload();
    } else {
      const data = await res.json();
      alert(data.error || 'Failed to delete');
    }
  } catch (err) {
    alert('Error deleting partner');
  }
}
</script>
@endpush
