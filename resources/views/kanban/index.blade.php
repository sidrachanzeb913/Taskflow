@extends('layouts.app')

@section('title', 'Kanban Board')
@section('page_title', 'Kanban Board')
@section('page_subtitle', 'Drag and drop tasks across workflow stages or open a task to collaborate')

@section('content')
<div class="card border rounded-4 p-3 mb-4">
  <form method="GET" action="{{ route('kanban.index') }}" class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex flex-wrap gap-2">
      <select name="project_id" class="form-select form-select-sm" style="width: 180px;" onchange="this.form.submit()">
        <option value="all">All Projects</option>
        @foreach($projects as $proj)
          <option value="{{ $proj->id }}" @selected(request('project_id') == $proj->id)>{{ $proj->name }}</option>
        @endforeach
      </select>
      <select name="assignee_id" class="form-select form-select-sm" style="width: 165px;" onchange="this.form.submit()">
        <option value="all">All Assignees</option>
        @foreach($teamMembers as $m)
          <option value="{{ $m->id }}" @selected(request('assignee_id') == $m->id)>{{ $m->name }}</option>
        @endforeach
      </select>
      <select name="priority" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
        <option value="all">All Priorities</option>
        <option value="high" @selected(request('priority') === 'high')>High</option>
        <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
        <option value="low" @selected(request('priority') === 'low')>Low</option>
      </select>
      <input type="search" name="search" value="{{ request('search') }}" placeholder="Filter tasks..." class="form-control form-control-sm" style="width: 180px;">
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newTaskModal">
      <i class="bi bi-plus-lg me-1"></i> New Task
    </button>
  </form>
</div>

<div class="row g-3 flex-nowrap overflow-auto pb-3">
  @foreach($columns as $colKey => $colLabel)
    @php $colTasks = $tasks->where('status', $colKey); @endphp
    <div class="col-10 col-md-4 col-xl" style="min-width: 260px;">
      <div class="tf-kanban-col rounded-4 border p-3 h-100" data-kanban-column="{{ $colKey }}">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="fw-bold small">{{ $colLabel }} <span class="text-muted font-monospace tabular-nums ms-1">{{ $colTasks->count() }}</span></div>
        </div>

        <div class="vstack gap-2 tf-kanban-dropzone" data-status="{{ $colKey }}">
          @foreach($colTasks as $task)
            <div class="card border rounded-3 p-3 tf-task-card" draggable="true" data-task-id="{{ $task->id }}">
              <div class="d-flex justify-content-between small text-muted mb-1">
                <span class="text-truncate me-2">{{ $task->project->name }}</span>
                <span class="fw-medium">{{ ucfirst($task->priority) }}</span>
              </div>
              <button
                type="button"
                class="btn btn-link p-0 text-start fw-semibold text-dark text-decoration-none mb-2"
                data-bs-toggle="modal"
                data-bs-target="#taskDetailModal-{{ $task->id }}"
              >
                {{ $task->title }}
              </button>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top small text-muted">
                <span>{{ $task->assignee?->name ?? 'Unassigned' }}</span>
                <span class="font-monospace tabular-nums {{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                  {{ $task->due_date->format('d-m-Y') }}
                </span>
              </div>
            </div>

            <!-- Task Detail & Comments Modal -->
            <div class="modal fade" id="taskDetailModal-{{ $task->id }}" tabindex="-1">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold">{{ $task->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="vstack gap-3 mb-4">
                      @csrf
                      @method('PUT')
                      <div>
                        <label class="form-label small fw-medium">Title</label>
                        <input type="text" name="title" value="{{ $task->title }}" required class="form-control">
                      </div>
                      <div class="row g-2">
                        <div class="col-md-3">
                          <label class="form-label small fw-medium">Stage</label>
                          <select name="status" class="form-select">
                            @foreach($columns as $k => $lbl)
                              <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="col-md-3">
                          <label class="form-label small fw-medium">Priority</label>
                          <select name="priority" class="form-select">
                            <option value="low" @selected($task->priority === 'low')>Low</option>
                            <option value="medium" @selected($task->priority === 'medium')>Medium</option>
                            <option value="high" @selected($task->priority === 'high')>High</option>
                          </select>
                        </div>
                        <div class="col-md-3">
                          <label class="form-label small fw-medium">Assignee</label>
                          <select name="assignee_id" class="form-select">
                            <option value="">Unassigned</option>
                            @foreach($teamMembers as $m)
                              <option value="{{ $m->id }}" @selected($task->assignee_id === $m->id)>{{ $m->name }}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="col-md-3">
                          <label class="form-label small fw-medium">Deadline</label>
                          <input type="date" name="due_date" value="{{ $task->due_date->format('Y-m-d') }}" required class="form-control">
                        </div>
                      </div>
                      <div>
                        <label class="form-label small fw-medium">Description</label>
                        <textarea name="description" rows="2" class="form-control">{{ $task->description }}</textarea>
                      </div>
                      <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary btn-sm">Save Task</button>
                      </div>
                    </form>

                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="mb-4">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm">Delete Task</button>
                    </form>

                    <hr>
                    <h6 class="fw-bold small mb-3">Team Comments ({{ $task->comments->count() }})</h6>
                    <div class="vstack gap-2 mb-3">
                      @forelse($task->comments as $comment)
                        <div class="p-2 bg-light rounded-3 small">
                          <div class="d-flex justify-content-between">
                            <strong>{{ $comment->author->name }}</strong>
                            <span class="text-muted">{{ $comment->created_at->diffForHumans() }}</span>
                          </div>
                          <p class="mb-0 mt-1">{{ $comment->body }}</p>
                        </div>
                      @empty
                        <p class="small text-muted">No comments yet.</p>
                      @endforelse
                    </div>

                    <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="d-flex gap-2">
                      @csrf
                      <input type="text" name="body" required placeholder="Add a comment..." class="form-control form-control-sm">
                      <button type="submit" class="btn btn-dark btn-sm">Post</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- New Task Modal -->
<div class="modal fade" id="newTaskModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('tasks.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title fw-bold">New Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <div>
          <label class="form-label small fw-medium">Task Title</label>
          <input type="text" name="title" required class="form-control">
        </div>
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label small fw-medium">Project</label>
            <select name="project_id" required class="form-select">
              @foreach($projects as $proj)
                <option value="{{ $proj->id }}" @selected(request('project_id') == $proj->id)>{{ $proj->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-medium">Assignee</label>
            <select name="assignee_id" class="form-select">
              <option value="">Unassigned</option>
              @foreach($teamMembers as $m)
                <option value="{{ $m->id }}">{{ $m->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="row g-2">
          <div class="col-md-4">
            <label class="form-label small fw-medium">Column</label>
            <select name="status" class="form-select">
              @foreach($columns as $k => $lbl)
                <option value="{{ $k }}" @selected($k === 'todo')>{{ $lbl }}</option>
              @endforeach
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
            <label class="form-label small fw-medium">Deadline</label>
            <input type="date" name="due_date" required value="{{ now()->addDays(5)->format('Y-m-d') }}" class="form-control">
          </div>
        </div>
        <div>
          <label class="form-label small fw-medium">Notes</label>
          <textarea name="description" rows="2" class="form-control"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Create Task</button>
      </div>
    </form>
  </div>
</div>
@endsection
