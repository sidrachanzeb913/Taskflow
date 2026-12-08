@extends('layouts.app')

@section('title', 'Projects')
@section('page_title', 'Projects')
@section('page_subtitle', 'Manage and monitor all active projects')

@section('content')
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-blue rounded-4 p-4"><div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['active'] }}</div><div class="small text-muted">Active Projects</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-indigo rounded-4 p-4"><div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['in_progress'] }}</div><div class="small text-muted">In Progress</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-green rounded-4 p-4"><div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['completed'] }}</div><div class="small text-muted">Completed</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="tf-kpi tf-kpi-rose rounded-4 p-4"><div class="h2 fw-bold mb-1 tabular-nums">{{ $metrics['at_risk'] }}</div><div class="small text-muted">At Risk Projects</div></div></div>
</div>

<div class="card border rounded-4 p-4">
  <form method="GET" action="{{ route('projects.index') }}" class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h2 class="h6 fw-bold mb-0">All Projects</h2>
    <div class="d-flex flex-wrap gap-2">
      <input type="search" name="search" value="{{ request('search') }}" placeholder="Search projects..." class="form-control form-control-sm" style="width: 210px;">
      <select name="status" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
        <option value="all">All Statuses</option>
        <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
        <option value="at_risk" @selected(request('status') === 'at_risk')>At Risk</option>
        <option value="not_started" @selected(request('status') === 'not_started')>Not Started</option>
        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
      </select>
      <select name="priority" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
        <option value="all">All Priorities</option>
        <option value="high" @selected(request('priority') === 'high')>High</option>
        <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
        <option value="low" @selected(request('priority') === 'low')>Low</option>
      </select>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newProjectModal">
        <i class="bi bi-plus-lg me-1"></i> New Project
      </button>
    </div>
  </form>

  <div class="row g-3">
    @forelse($projects as $proj)
      @php
        $totalTasks = $proj->tasks->count();
        $doneTasks = $proj->tasks->where('status', 'done')->count();
      @endphp
      <div class="col-md-6 col-xl-4">
        <div class="card border rounded-4 p-3 h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
              <a href="{{ route('kanban.index', ['project_id' => $proj->id]) }}" class="fw-bold text-dark text-decoration-none">
                {{ $proj->name }}
              </a>
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                  <i class="bi bi-three-dots"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item small" href="{{ route('kanban.index', ['project_id' => $proj->id]) }}">Open Kanban Board</a></li>
                  <li>
                    <button
                      type="button"
                      class="dropdown-item small"
                      data-bs-toggle="modal"
                      data-bs-target="#editProjectModal"
                      data-project-id="{{ $proj->id }}"
                      data-project-name="{{ $proj->name }}"
                      data-project-description="{{ $proj->description }}"
                      data-project-status="{{ $proj->status }}"
                      data-project-priority="{{ $proj->priority }}"
                      data-project-due="{{ $proj->due_date->format('Y-m-d') }}"
                    >Edit Project</button>
                  </li>
                  <li>
                    <form method="POST" action="{{ route('projects.destroy', $proj) }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="dropdown-item small text-danger">Delete Project</button>
                    </form>
                  </li>
                </ul>
              </div>
            </div>

            <div class="small mb-2">
              <span class="fw-medium text-primary">{{ ucwords(str_replace('_', ' ', $proj->status)) }}</span>
              <span class="text-muted mx-1">·</span>
              <span class="fw-medium text-secondary">{{ ucfirst($proj->priority) }} Priority</span>
            </div>

            @if($proj->description)
              <p class="text-muted small mb-3">{{ Str::limit($proj->description, 95) }}</p>
            @endif
          </div>

          <div>
            <div class="d-flex justify-content-between small mb-1">
              <span class="text-muted">Progress</span>
              <span class="fw-semibold font-monospace tabular-nums">{{ $proj->progress_percent }}%</span>
            </div>
            <div class="progress mb-2" style="height: 8px;">
              <div class="progress-bar bg-primary" style="width: {{ $proj->progress_percent }}%"></div>
            </div>
            <div class="small text-muted mb-3 tabular-nums">{{ $doneTasks }}/{{ $totalTasks }} tasks completed</div>

            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                @foreach($proj->members->take(3) as $m)
                  <span class="tf-avatar-sm me-1" title="{{ $m->name }}">{{ $m->initials() }}</span>
                @endforeach
              </div>
              <span class="small font-monospace tabular-nums text-muted">Due: {{ $proj->due_date->format('d-m-Y') }}</span>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center py-5 text-muted">No projects found.</div>
    @endforelse
  </div>

  <div class="mt-4 d-flex justify-content-end">
    {{ $projects->links('pagination::bootstrap-5') }}
  </div>
</div>

<!-- Create Project Modal -->
<div class="modal fade" id="newProjectModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('projects.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title fw-bold">New Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <div>
          <label class="form-label small fw-medium">Project Name</label>
          <input type="text" name="name" required class="form-control">
        </div>
        <div>
          <label class="form-label small fw-medium">Description</label>
          <textarea name="description" rows="2" class="form-control"></textarea>
        </div>
        <div class="row g-2">
          <div class="col-md-4">
            <label class="form-label small fw-medium">Status</label>
            <select name="status" class="form-select">
              <option value="not_started">Not Started</option>
              <option value="in_progress" selected>In Progress</option>
              <option value="at_risk">At Risk</option>
              <option value="completed">Completed</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-medium">Priority</label>
            <select name="priority" class="form-select">
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-medium">Due Date</label>
            <input type="date" name="due_date" required value="{{ now()->addDays(14)->format('Y-m-d') }}" class="form-control">
          </div>
        </div>
        <div>
          <label class="form-label small fw-medium">Assign Team Members</label>
          <select name="members[]" multiple class="form-select" size="4">
            @foreach($teamMembers as $member)
              <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->title }})</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Create Project</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Project Modal -->
<div class="modal fade" id="editProjectModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" id="editProjectForm" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <div>
          <label class="form-label small fw-medium">Project Name</label>
          <input type="text" name="name" id="editProjectName" required class="form-control">
        </div>
        <div>
          <label class="form-label small fw-medium">Description</label>
          <textarea name="description" id="editProjectDescription" rows="2" class="form-control"></textarea>
        </div>
        <div class="row g-2">
          <div class="col-md-4">
            <label class="form-label small fw-medium">Status</label>
            <select name="status" id="editProjectStatus" class="form-select">
              <option value="not_started">Not Started</option>
              <option value="in_progress">In Progress</option>
              <option value="at_risk">At Risk</option>
              <option value="completed">Completed</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-medium">Priority</label>
            <select name="priority" id="editProjectPriority" class="form-select">
              <option value="low">Low</option>
              <option value="medium">Medium</option>
              <option value="high">High</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-medium">Due Date</label>
            <input type="date" name="due_date" id="editProjectDue" required class="form-control">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>
@endsection
