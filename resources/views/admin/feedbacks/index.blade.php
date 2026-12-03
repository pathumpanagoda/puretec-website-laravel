@extends('layouts.admin')

@section('title', 'Admin Feedbacks')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Customer Feedbacks</h1>
  </div>
  <a href="{{ route('admin.feedbacks.create') }}" class="btn btn-gold">
    <i class="fas fa-plus"></i> Add Feedback
  </a>
</div>

@if($feedbacks->isEmpty())
  <div class="admin-empty">
    <i class="fas fa-comments" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
    <h3>No feedbacks yet</h3>
    <p>Add your first customer feedback testimonial.</p>
  </div>
@else
  <div style="overflow-x: auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Avatar</th>
          <th>Customer</th>
          <th>Company</th>
          <th>Rating</th>
          <th>Feedback</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($feedbacks as $fb)
          <tr>
            <td>
              @if($fb->imageUrl)
                <img src="{{ asset($fb->imageUrl) }}" alt="{{ $fb->customerName }}" class="admin-table-image" style="border-radius: 50%;">
              @else
                <div class="admin-table-image" style="border-radius: 50%; background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center; border: none; font-weight: 700;">{{ strtoupper(substr($fb->customerName, 0, 1)) }}</div>
              @endif
            </td>
            <td style="color: var(--text-primary); font-weight: 500;">{{ $fb->customerName }}</td>
            <td>{{ $fb->company ?: '—' }}</td>
            <td>{!! star_rating_html($fb->rating) !!}</td>
            <td style="max-width: 300px;">{{ \Illuminate\Support\Str::limit($fb->feedback, 80) }}</td>
            <td>
              <div class="admin-actions">
                <a href="{{ route('admin.feedbacks.edit', $fb->id) }}" class="admin-edit-btn">Edit</a>
                <button type="button" class="admin-delete-btn" onclick="deleteFeedback('{{ $fb->id }}')">Delete</button>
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
async function deleteFeedback(id) {
  if (!confirm('Are you sure you want to delete this feedback?')) return;
  try {
    const res = await adminFetch(`{{ url('admin/api/feedbacks') }}/${id}`, { method: 'DELETE' });
    if (res.ok) {
      window.location.reload();
    } else {
      const data = await res.json();
      alert(data.error || 'Failed to delete');
    }
  } catch (err) {
    alert('Error deleting feedback');
  }
}
</script>
@endpush
