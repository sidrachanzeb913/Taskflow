<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::with(['tasks', 'members'])->latest()->get();
        $tasks = Task::with(['project', 'assignee'])->orderBy('due_date')->get();

        $metrics = [
            'active' => $projects->where('status', '!=', 'completed')->count(),
            'in_progress' => $projects->where('status', 'in_progress')->count(),
            'completed' => $projects->where('status', 'completed')->count(),
            'at_risk' => $projects->where('status', 'at_risk')->count(),
        ];

        $columns = [
            ['id' => 'backlog', 'label' => 'Backlog', 'bar' => 'bg-secondary'],
            ['id' => 'todo', 'label' => 'To Do', 'bar' => 'bg-info'],
            ['id' => 'in_progress', 'label' => 'In Progress', 'bar' => 'bg-primary'],
            ['id' => 'review', 'label' => 'Review', 'bar' => 'bg-warning'],
            ['id' => 'done', 'label' => 'Done', 'bar' => 'bg-success'],
        ];

        $pipeline = collect($columns)->map(function ($col) use ($tasks) {
            return [
                'id' => $col['id'],
                'label' => $col['label'],
                'bar' => $col['bar'],
                'count' => $tasks->where('status', $col['id'])->count(),
            ];
        });

        $upcomingTasks = $tasks->where('status', '!=', 'done')->take(6);
        $myOpenCount = $tasks->where('assignee_id', $request->user()->id)->where('status', '!=', 'done')->count();

        return view('dashboard', compact('projects', 'tasks', 'metrics', 'pipeline', 'upcomingTasks', 'myOpenCount'));
    }
}
