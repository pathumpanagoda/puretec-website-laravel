@extends('layouts.admin')

@section('title', 'Admin Free Services')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Free Services</h1>
  </div>
  <a href="{{ route('admin.free-services.create') }}" class="btn btn-gold">
    <i class="fas fa-plus"></i> Add Service
  </a>
</div>

@if($services->isEmpty())
  <div class="admin-empty">
    <i class="fas fa-bolt" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
    <h3>No free services yet</h3>
    <p>Add your first free service to get started.</p>
  </div>
@else
  <div style="overflow-x: auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image / Icon</th>
          <th>Title</th>
          <th>Download</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($services as $service)
          <tr>
            <td>
              @if($service->imageUrl)
                <img src="{{ asset($service->imageUrl) }}" alt="{{ $service->title }}" class="admin-table-image">
              @else
                <div class="admin-table-image" style="background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center; border: none; font-size: 1.5rem;">
                  @if(filled($service->icon))
                    {{ $service->icon }}
                  @else
                    <i class="fas fa-bolt" style="opacity: 0.35; font-size: 1.1rem;"></i>
                  @endif
                </div>
              @endif
            </td>
            <td style="color: var(--text-primary); font-weight: 500;">{{ $service->title }}</td>
            <td>
              @if(filled($service->downloadFile))
                <span style="color: var(--accent-gold); font-size: 0.82rem; font-weight: 600;">
                  <i class="fas fa-file-arrow-down"></i> {{ $service->downloadLabel() }}
                </span>
              @elseif(filled($service->downloadUrl))
                <span style="color: #4ade80; font-size: 0.82rem; font-weight: 600;">
                  <i class="fas fa-link"></i> External Link
                </span>
              @else
                <span style="color: var(--text-tertiary);">—</span>
              @endif
            </td>
            <td style="max-width: 300px;">{{ \Illuminate\Support\Str::limit($service->description, 80) }}</td>
            <td>
              <div class="admin-actions">
                <a href="{{ route('admin.free-services.edit', $service->id) }}" class="admin-edit-btn">Edit</a>
                <button type="button" class="admin-delete-btn" onclick="deleteService('{{ $service->id }}')">Delete</button>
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
async function deleteService(id) {
  if (!confirm('Are you sure you want to delete this service?')) return;
  try {
    const res = await adminFetch(`{{ url('admin/api/free-services') }}/${id}`, { method: 'DELETE' });
    if (res.ok) {
      window.location.reload();
    } else {
      const data = await res.json();
      alert(data.error || 'Failed to delete');
    }
  } catch (err) {
    alert('Error deleting service');
  }
}
</script>
@endpush
