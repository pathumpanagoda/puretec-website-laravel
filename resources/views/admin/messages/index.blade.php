@extends('layouts.admin')

@section('title', 'Admin Messages')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <h1 class="admin-page-title">Contact Messages</h1>
  </div>
</div>

@if($messages->isEmpty())
  <div class="admin-empty">
    <i class="fas fa-envelope-open" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
    <h3>No messages</h3>
    <p>You're all caught up!</p>
  </div>
@else
  <div style="overflow-x: auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Status</th>
          <th>Sender</th>
          <th>Subject</th>
          <th>Message</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($messages as $msg)
          <tr style="{{ $msg->isRead ? 'opacity: 0.8;' : 'background: rgba(212,168,67,0.05); font-weight: 500;' }}">
            <td>
              @if(!$msg->isRead)
                <span class="admin-badge admin-badge-gold">New</span>
              @else
                <span class="admin-badge" style="background: var(--bg-tertiary);">Read</span>
              @endif
            </td>
            <td>
              <div style="color: var(--text-primary);">{{ $msg->name }}</div>
              <div style="font-size: 0.8rem; color: var(--text-tertiary);">{{ $msg->email }}</div>
            </td>
            <td>{{ $msg->subject }}</td>
            <td style="max-width: 300px;">
              <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: pointer;" onclick='alert(@json($msg->message))'>
                {{ $msg->message }}
              </div>
            </td>
            <td><span style="font-size: 0.85rem;">{{ $msg->createdAt->format('M d, Y') }}</span></td>
            <td>
              <div class="admin-actions">
                @if(!$msg->isRead)
                  <button type="button" class="admin-edit-btn" onclick="markRead('{{ $msg->id }}')">Mark Read</button>
                @endif
                <button type="button" class="admin-delete-btn" onclick="deleteMessage('{{ $msg->id }}')">Delete</button>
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
async function markRead(id) {
  try {
    const res = await adminFetch('{{ route("admin.messages.action") }}', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'read', id })
    });
    if (res.ok) window.location.reload();
  } catch (err) {
    alert('Error marking as read');
  }
}

async function deleteMessage(id) {
  if (!confirm('Are you sure you want to delete this message?')) return;
  try {
    const res = await adminFetch('{{ route("admin.messages.action") }}', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'delete', id })
    });
    if (res.ok) window.location.reload();
  } catch (err) {
    alert('Error deleting message');
  }
}
</script>
@endpush
