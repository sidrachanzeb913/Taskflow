@extends('layouts.app')

@section('title', 'Team Members')
@section('page_title', 'Team Members')
@section('page_subtitle', 'Collaborators available for project membership and Kanban task assignment')

@section('content')
<div class="card border rounded-4 p-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h6 fw-bold mb-0">Team Directory ({{ $members->count() }})</h2>
    @if(in_array(auth()->user()->role, ['admin', 'manager']))
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#inviteMemberModal">
        <i class="bi bi-person-plus me-1"></i> Invite Member
      </button>
    @endif
  </div>

  <div class="row g-3">
    @foreach($members as $m)
      @php
        $assigned = $m->assignedTasks->count();
        $done = $m->assignedTasks->where('status', 'done')->count();
        $pct = $assigned > 0 ? round(($done / $assigned) * 100) : 0;
      @endphp
      <div class="col-md-6 col-xl-4">
        <div class="card border rounded-4 p-3 h-100">
          <div class="d-flex align-items-center gap-3 mb-3">
            <span class="tf-avatar-lg">{{ $m->initials() }}</span>
            <div class="overflow-hidden">
              <h3 class="h6 fw-bold mb-0 text-truncate">{{ $m->name }}</h3>
              <div class="small text-muted text-truncate">{{ $m->title }}</div>
              <div class="text-muted text-truncate" style="font-size: 11px;">{{ $m->email }}</div>
            </div>
          </div>
          <div class="small mb-3">
            <span class="text-primary fw-medium text-capitalize">{{ $m->role }}</span>
            <span class="text-muted mx-1">·</span>
            <span class="text-capitalize">{{ $m->status }}</span>
          </div>
          <div class="mt-auto pt-2 border-top">
            <div class="d-flex justify-content-between small mb-1">
              <span class="text-muted">Task Completion</span>
              <span class="font-monospace tabular-nums">{{ $done }}/{{ $assigned }} ({{ $pct }}%)</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- Invite Member Modal -->
<div class="modal fade" id="inviteMemberModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('team.invite') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Invite Team Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <div>
          <label class="form-label small fw-medium">Full Name</label>
          <input type="text" name="name" required class="form-control">
        </div>
        <div>
          <label class="form-label small fw-medium">Email</label>
          <input type="email" name="email" required class="form-control">
        </div>
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label small fw-medium">Job Title</label>
            <input type="text" name="title" required value="Team Collaborator" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-medium">Role</label>
            <select name="role" class="form-select">
              <option value="member">Member</option>
              <option value="manager">Manager</option>
              @if(auth()->user()->role === 'admin')
                <option value="admin">Admin</option>
              @endif
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Send Invite</button>
      </div>
    </form>
  </div>
</div>
@endsection
