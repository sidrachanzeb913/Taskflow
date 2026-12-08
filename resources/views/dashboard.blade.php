@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Overview of project velocity, pipeline stages, and upcoming deadlines')

@section('content')
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="tf-kpi tf-kpi-blue rounded-4 p-4">
      <div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['active'] }}</div>
      <div class="small text-muted">Active Projects</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="tf-kpi tf-kpi-indigo rounded-4 p-4">
      <div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['in_progress'] }}</div>
      <div class="small text-muted">In Progress</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="tf-kpi tf-kpi-green rounded-4 p-4">
      <div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['completed'] }}</div>
      <div class="small text-muted">Completed</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="tf-kpi tf-kpi-rose rounded-4 p-4">
      <div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['at_risk'] }}</div>
      <div class="small text-muted">At Risk Projects</div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="card border rounded-4 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0">Kanban Pipeline Overview</h2>
          <p class="text-muted small mb-0">Live task counts across stages ({{ $tasks->count() }} total)</p>
        </div>
        <a href="{{ route('kanban.index') }}" class="btn btn-sm btn-light border">Open Board</a>
      </div>

      @php $maxCount = max(1, $pipeline->max('count')); @endphp
      <div class="vstack gap-3 my-auto">
        @foreach($pipeline as $stage)
          @php $pct = round(($stage['count'] / $maxCount) * 100); @endphp
          <div>
            <div class="d-flex justify-content-between small mb-1">
              <span class="fw-medium">{{ $stage['label'] }}</span>
              <span class="text-muted font-monospace tabular-nums">{{ $stage['count'] }} tasks</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar {{ $stage['bar'] }}" style="width: {{ $stage['count'] > 0 ? max(6, $pct) : 0 }}%"></div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="pt-3 mt-3 border-top small text-muted">
        Assigned to you: <strong class="text-dark tabular-nums">{{ $myOpenCount }}</strong> open tasks
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card border rounded-4 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Priority Deadlines</h2>
        <a href="{{ route('deadlines.index') }}" class="small text-decoration-none fw-medium">View all</a>
      </div>
      <div class="list-group list-group-flush">
        @forelse($upcomingTasks as $task)
          <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
            <div class="me-3 text-truncate">
              <a href="{{ route('kanban.index', ['project_id' => $task->project_id]) }}" class="fw-medium text-dark text-decoration-none d-block text-truncate">
                {{ $task->title }}
              </a>
              <span class="text-muted small">{{ $task->project->name }} · {{ ucfirst($task->priority) }} Priority</span>
            </div>
            <span class="small font-monospace tabular-nums {{ $task->isOverdue() ? 'text-danger fw-semibold' : 'text-muted' }}">
              {{ $task->due_date->format('d-m-Y') }}
            </span>
          </div>
        @empty
          <p class="text-muted small my-4 text-center">All tasks completed.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

<div class="card border rounded-4 p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h6 fw-bold mb-0">Project Progress Tracker</h2>
    <a href="{{ route('projects.index') }}" class="small text-decoration-none fw-medium">Manage all projects</a>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr class="text-muted small">
          <th>Project</th>
          <th>Status</th>
          <th>Progress</th>
          <th class="text-end">Due Date</th>
        </tr>
      </thead>
      <tbody>
        @foreach($projects->take(6) as $proj)
          <tr>
            <td class="fw-medium">
              <a href="{{ route('kanban.index', ['project_id' => $proj->id]) }}" class="text-dark text-decoration-none">
                {{ $proj->name }}
              </a>
            </td>
            <td class="small">{{ ucwords(str_replace('_', ' ', $proj->status)) }}</td>
            <td style="min-width: 180px;">
              <div class="d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" style="height: 8px;">
                  <div class="progress-bar bg-primary" style="width: {{ $proj->progress_percent }}%"></div>
                </div>
                <span class="small font-monospace tabular-nums">{{ $proj->progress_percent }}%</span>
              </div>
            </td>
            <td class="text-end small font-monospace tabular-nums text-muted">{{ $proj->due_date->format('d-m-Y') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
