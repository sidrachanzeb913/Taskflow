<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::with('assignedTasks')->orderBy('id')->get();
        $projects = Project::all();
        $tasks = Task::all();
        $logs = ActivityLog::with('actor')->latest()->limit(25)->get();

        $today = now()->toDateString();
        $metrics = [
            'active_users' => $users->where('status', 'active')->count(),
            'total_users' => $users->count(),
            'total_projects' => $projects->count(),
            'total_tasks' => $tasks->count(),
            'completed_tasks' => $tasks->where('status', 'done')->count(),
            'overdue_tasks' => $tasks->where('status', '!=', 'done')->where('due_date', '<', $today)->count(),
        ];

        return view('admin.index', compact('users', 'metrics', 'logs'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot modify your own role/status here.']);
        }

        $validated = $request->validate([
            'role' => ['required', 'in:admin,manager,member'],
            'status' => ['required', 'in:active,invited,suspended'],
        ]);

        $user->update($validated);

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => "updated access ({$user->role} / {$user->status})",
            'entity_type' => 'user',
            'entity_title' => $user->name,
        ]);

        return back()->with('success', "Updated permissions for {$user->name}.");
    }
}
