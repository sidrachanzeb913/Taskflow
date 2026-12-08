@extends('layouts.app')

@section('title', 'Admin Console')
@section('page_title', 'Admin Console')
@section('page_subtitle', 'Organization governance, user permissions, and activity audit trail')

@section('content')
@php
  $completionRate = $metrics['total_tasks'] > 0 ? round(($metrics['completed_tasks'] / $metrics['total_tasks']) * 100) : 0;
@endphp

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-blue rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $metrics['active_users'] }}/{{ $metrics['total_users'] }}</div><div class="small text-muted">Active Members</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-indigo rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $metrics['total_projects'] }}</div><div class="small text-muted">Total Projects</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-green rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $completionRate }}%</div><div class="small text-muted">Completion Rate</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-rose rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $metrics['overdue_tasks'] }}</div><div class="small text-muted">Overdue Tasks</div></div></div>
</div>

<div class="card border rounded-4 p-4 mb-4">
  <h2 class="h6 fw-bold mb-3">User Accounts & Role Permissions</h2>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr class="text-muted small">
          <th>Member</th>
          <th>Title</th>
          <th>Role</th>
          <th>Status</th>
          <th class="text-end">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          <tr>
            <td>
              <div class="fw-medium small">{{ $u->name }}</div>
              <div class="text-muted" style="font-size: 12px;">{{ $u->email }}</div>
            </td>
            <td class="small text-muted">{{ $u->title }}</td>
            <td>
              <select name="role" form="user-form-{{ $u->id }}" class="form-select form-select-sm" @disabled($u->id === auth()->id())>
                <option value="admin" @selected($u->role === 'admin')>Admin</option>
                <option value="manager" @selected($u->role === 'manager')>Manager</option>
                <option value="member" @selected($u->role === 'member')>Member</option>
              </select>
            </td>
            <td>
              <select name="status" form="user-form-{{ $u->id }}" class="form-select form-select-sm" @disabled($u->id === auth()->id())>
                <option value="active" @selected($u->status === 'active')>Active</option>
                <option value="invited" @selected($u->status === 'invited')>Invited</option>
                <option value="suspended" @selected($u->status === 'suspended')>Suspended</option>
              </select>
            </td>
            <td class="text-end">
              <form id="user-form-{{ $u->id }}" method="POST" action="{{ route('admin.users.update', $u) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-outline-primary" @disabled($u->id === auth()->id())>Update</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="card border rounded-4 p-4">
  <h2 class="h6 fw-bold mb-3">Recent Activity Audit Log</h2>
  <div class="list-group list-group-flush">
    @foreach($logs as $log)
      <div class="list-group-item px-0 d-flex justify-content-between align-items-center small">
        <span>
          <strong>{{ $log->actor?->name ?? 'System' }}</strong>
          {{ $log->action }} {{ $log->entity_type }}
          <strong>{{ $log->entity_title }}</strong>
        </span>
        <span class="text-muted">{{ $log->created_at->diffForHumans() }}</span>
      </div>
    @endforeach
  </div>
</div>
@endsection
