@extends('layouts.app')

@section('title', 'Deadlines')
@section('page_title', 'Deadlines')
@section('page_subtitle', 'Track overdue deliverables and approaching project due dates')

@section('content')
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="tf-kpi tf-kpi-rose rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $overdue->count() }}</div><div class="small text-muted">Overdue Tasks</div></div></div>
  <div class="col-md-4"><div class="tf-kpi tf-kpi-amber rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $soon->count() }}</div><div class="small text-muted">Due Within 48 Hours</div></div></div>
  <div class="col-md-4"><div class="tf-kpi tf-kpi-blue rounded-4 p-4"><div class="h3 fw-bold mb-1 tabular-nums">{{ $openTasks->count() }}</div><div class="small text-muted">Total Open Deadlines</div></div></div>
</div>

@php
  $groups = [
    ['title' => 'Overdue Milestones', 'class' => 'text-danger', 'items' => $overdue],
    ['title' => 'Due Within 48 Hours', 'class' => 'text-warning-emphasis', 'items' => $soon],
    ['title' => 'Upcoming This Week', 'class' => 'text-primary', 'items' => $week],
    ['title' => 'Scheduled Later', 'class' => 'text-dark', 'items' => $later],
  ];
@endphp

@foreach($groups as $group)
  @if($group['items']->count() > 0)
    <div class="card border rounded-4 p-4 mb-4">
      <h2 class="h6 fw-bold mb-3 {{ $group['class'] }}">{{ $group['title'] }} ({{ $group['items']->count() }})</h2>
      <div class="list-group list-group-flush">
        @foreach($group['items'] as $task)
          <div class="list-group-item px-0 d-flex justify-content-between align-items-center gap-3">
            <div>
              <a href="{{ route('kanban.index', ['project_id' => $task->project_id]) }}" class="fw-semibold text-dark text-decoration-none">
                {{ $task->title }}
              </a>
              <div class="small text-muted">{{ $task->project->name }} · {{ ucfirst($task->priority) }} Priority</div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span class="small text-muted d-none d-sm-inline">{{ $task->assignee?->name ?? 'Unassigned' }}</span>
              <span class="small font-monospace tabular-nums">{{ $task->due_date->format('d-m-Y') }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
@endforeach
@endsection
