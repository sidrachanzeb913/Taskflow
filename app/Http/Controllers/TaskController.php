<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $query = Task::with(['project', 'assignee', 'comments.author'])->orderBy('position')->latest();

        if ($request->filled('project_id') && $request->input('project_id') !== 'all') {
            $query->where('project_id', $request->integer('project_id'));
        }
        if ($request->filled('assignee_id') && $request->input('assignee_id') !== 'all') {
            $query->where('assignee_id', $request->integer('assignee_id'));
        }
        if ($request->filled('priority') && $request->input('priority') !== 'all') {
            $query->where('priority', $request->input('priority'));
        }
        if ($search = $request->string('search')->trim()->toString()) {
            $query->where('title', 'like', "%{$search}%");
        }

        $tasks = $query->get();
        $projects = Project::orderBy('name')->get();
        $teamMembers = User::orderBy('name')->get();

        $columns = [
            'backlog' => 'Backlog',
            'todo' => 'To Do',
            'in_progress' => 'In Progress',
            'review' => 'Review',
            'done' => 'Done',
        ];

        return view('kanban.index', compact('tasks', 'projects', 'teamMembers', 'columns'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'title' => ['required', 'string', 'min:2', 'max:160'],
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', 'in:backlog,todo,in_progress,review,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'due_date' => ['required', 'date'],
        ]);

        $task = Task::create([
            ...$validated,
            'description' => $validated['description'] ?? '',
            'created_by_id' => $request->user()->id,
        ]);

        if ($task->assignee_id && $task->assignee_id !== $request->user()->id) {
            Notification::create([
                'user_id' => $task->assignee_id,
                'type' => 'assignment',
                'title' => "New task assigned: {$task->title}",
                'message' => "Deadline {$task->due_date->format('Y-m-d')} · Priority {$task->priority}.",
                'related_project_id' => $task->project_id,
                'related_task_id' => $task->id,
            ]);
        }

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'created',
            'entity_type' => 'task',
            'entity_title' => $task->title,
        ]);

        return back()->with('success', 'Task created.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:160'],
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', 'in:backlog,todo,in_progress,review,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'due_date' => ['required', 'date'],
        ]);

        $prevAssignee = $task->assignee_id;
        $task->update($validated);

        if ($task->assignee_id && $task->assignee_id !== $prevAssignee && $task->assignee_id !== $request->user()->id) {
            Notification::create([
                'user_id' => $task->assignee_id,
                'type' => 'assignment',
                'title' => "Assigned to task: {$task->title}",
                'message' => "Deadline {$task->due_date->format('Y-m-d')}.",
                'related_project_id' => $task->project_id,
                'related_task_id' => $task->id,
            ]);
        }

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'updated',
            'entity_type' => 'task',
            'entity_title' => $task->title,
        ]);

        return back()->with('success', 'Task updated.');
    }

    public function move(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:backlog,todo,in_progress,review,done'],
        ]);

        $task->update(['status' => $validated['status']]);

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'moved to ' . str_replace('_', ' ', $validated['status']),
            'entity_type' => 'task',
            'entity_title' => $task->title,
        ]);

        return response()->json(['ok' => true, 'status' => $task->status]);
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $title = $task->title;
        $task->delete();

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'deleted',
            'entity_type' => 'task',
            'entity_title' => $title,
        ]);

        return back()->with('success', 'Task deleted.');
    }

    public function addComment(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        TaskComment::create([
            'task_id' => $task->id,
            'author_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        if ($task->assignee_id && $task->assignee_id !== $request->user()->id) {
            Notification::create([
                'user_id' => $task->assignee_id,
                'type' => 'assignment',
                'title' => "New comment on {$task->title}",
                'message' => substr($validated['body'], 0, 120),
                'related_project_id' => $task->project_id,
                'related_task_id' => $task->id,
            ]);
        }

        return back()->with('success', 'Comment posted.');
    }
}
