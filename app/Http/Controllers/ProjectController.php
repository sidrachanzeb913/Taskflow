<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $allProjects = Project::with('tasks')->get();
        $metrics = [
            'active' => $allProjects->where('status', '!=', 'completed')->count(),
            'in_progress' => $allProjects->where('status', 'in_progress')->count(),
            'completed' => $allProjects->where('status', 'completed')->count(),
            'at_risk' => $allProjects->where('status', 'at_risk')->count(),
        ];

        $query = Project::with(['tasks', 'members'])->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('priority') && $request->input('priority') !== 'all') {
            $query->where('priority', $request->input('priority'));
        }

        $projects = $query->paginate(6)->withQueryString();
        $teamMembers = User::orderBy('name')->get();

        return view('projects.index', compact('projects', 'metrics', 'teamMembers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:not_started,in_progress,at_risk,completed'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['required', 'date'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer', 'exists:users,id'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
            'owner_id' => $request->user()->id,
        ]);

        $memberIds = collect($validated['members'] ?? [])->push($request->user()->id)->unique()->all();
        $syncData = [];
        foreach ($memberIds as $id) {
            $syncData[$id] = ['role' => $id === $request->user()->id ? 'lead' : 'contributor'];
            if ($id !== $request->user()->id) {
                Notification::create([
                    'user_id' => $id,
                    'type' => 'project',
                    'title' => "Added to project: {$project->name}",
                    'message' => "You were added as a collaborator (Due {$project->due_date->format('Y-m-d')}).",
                    'related_project_id' => $project->id,
                ]);
            }
        }
        $project->members()->sync($syncData);

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'created',
            'entity_type' => 'project',
            'entity_title' => $project->name,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:not_started,in_progress,at_risk,completed'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['required', 'date'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer', 'exists:users,id'],
        ]);

        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
        ]);

        if (isset($validated['members'])) {
            $project->members()->sync($validated['members']);
        }

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'updated',
            'entity_type' => 'project',
            'entity_title' => $project->name,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $name = $project->name;
        $project->delete();

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'deleted',
            'entity_type' => 'project',
            'entity_title' => $name,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
}
