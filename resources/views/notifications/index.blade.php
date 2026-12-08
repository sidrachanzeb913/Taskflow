@extends('layouts.app')

@section('title', 'Notifications')
@section('page_title', 'Notifications')
@section('page_subtitle', 'Task assignments, comments, and deadline alerts')

@section('content')
<div class="card border rounded-4 p-4" style="max-width: 880px;">
  <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
    <h2 class="h6 fw-bold mb-0">Alerts & Updates</h2>
    <form method="POST" action="{{ route('notifications.readAll') }}">
      @csrf
      <button type="submit" class="btn btn-sm btn-light border">Mark all as read</button>
    </form>
  </div>

  <div class="list-group list-group-flush">
    @forelse($notifications as $notif)
      <div class="list-group-item px-2 py-3 d-flex justify-content-between align-items-start gap-3 {{ $notif->is_read ? '' : 'bg-light rounded-3' }}">
        <div>
          <div class="fw-semibold small">{{ $notif->title }}</div>
          <div class="small text-muted mt-1">{{ $notif->message }}</div>
          <div class="text-muted mt-1" style="font-size: 11px;">{{ $notif->created_at->diffForHumans() }}</div>
        </div>
        @if(!$notif->is_read)
          <form method="POST" action="{{ route('notifications.read', $notif) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-link btn-sm text-decoration-none">Mark read</button>
          </form>
        @endif
      </div>
    @empty
      <p class="text-muted small text-center py-4 mb-0">No notifications yet.</p>
    @endforelse
  </div>
</div>
@endsection
