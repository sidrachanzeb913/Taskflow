<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $members = User::with('assignedTasks')->orderBy('name')->get();
        return view('team.index', compact('members'));
    }

    public function invite(Request $request): RedirectResponse
    {
        if (!in_array($request->user()->role, ['admin', 'manager'], true)) {
            abort(403, 'Only admins and managers can invite team members.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'title' => ['required', 'string', 'min:2', 'max:100'],
            'role' => ['required', 'in:admin,manager,member'],
        ]);

        if ($validated['role'] === 'admin' && $request->user()->role !== 'admin') {
            abort(403, 'Only administrators can invite another admin.');
        }

        $member = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'title' => $validated['title'],
            'role' => $validated['role'],
            'status' => 'invited',
            'password' => Hash::make(Str::random(32)),
        ]);

        ActivityLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'invited',
            'entity_type' => 'member',
            'entity_title' => $member->name,
        ]);

        return back()->with('success', 'Team member added.');
    }

    public function deadlines(): View
    {
        $openTasks = Task::with(['project', 'assignee'])
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->get();

        $today = now()->startOfDay();
        $overdue = $openTasks->filter(fn ($t) => $t->due_date->lt($today));
        $soon = $openTasks->filter(fn ($t) => $t->due_date->gte($today) && $t->due_date->lte($today->copy()->addDays(2)));
        $week = $openTasks->filter(fn ($t) => $t->due_date->gt($today->copy()->addDays(2)) && $t->due_date->lte($today->copy()->addDays(7)));
        $later = $openTasks->filter(fn ($t) => $t->due_date->gt($today->copy()->addDays(7)));

        return view('deadlines.index', compact('openTasks', 'overdue', 'soon', 'week', 'later'));
    }
}
