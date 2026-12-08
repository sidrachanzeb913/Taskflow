<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::count() > 0) {
            return;
        }

        $elena = User::create([
            'name' => 'Elena Vance',
            'email' => 'elena.vance@taskflow.local',
            'password' => Hash::make(Str::random(32)),
            'role' => 'manager',
            'title' => 'Product Lead',
            'status' => 'active',
        ]);

        $marcus = User::create([
            'name' => 'Marcus Chen',
            'email' => 'marcus.chen@taskflow.local',
            'password' => Hash::make(Str::random(32)),
            'role' => 'member',
            'title' => 'Senior Frontend Engineer',
            'status' => 'active',
        ]);

        $sora = User::create([
            'name' => 'Sora Takahashi',
            'email' => 'sora.takahashi@taskflow.local',
            'password' => Hash::make(Str::random(32)),
            'role' => 'member',
            'title' => 'Lead UI/UX Designer',
            'status' => 'active',
        ]);

        $arjun = User::create([
            'name' => 'Arjun Patel',
            'email' => 'arjun.patel@taskflow.local',
            'password' => Hash::make(Str::random(32)),
            'role' => 'member',
            'title' => 'Backend Architect',
            'status' => 'active',
        ]);

        $web = Project::create([
            'name' => 'Website Redesign',
            'description' => 'Revamp marketing homepage, pricing architecture, and responsive design system.',
            'status' => 'in_progress',
            'priority' => 'high',
            'due_date' => now()->addDays(14)->toDateString(),
            'owner_id' => $elena->id,
        ]);
        $web->members()->sync([$elena->id, $marcus->id, $sora->id]);

        $mobile = Project::create([
            'name' => 'Mobile App Development',
            'description' => 'Cross-platform iOS and Android client with offline task sync and deadline alerts.',
            'status' => 'in_progress',
            'priority' => 'high',
            'due_date' => now()->addDays(28)->toDateString(),
            'owner_id' => $elena->id,
        ]);
        $mobile->members()->sync([$elena->id, $marcus->id, $arjun->id]);

        $api = Project::create([
            'name' => 'API Integration',
            'description' => 'Unified webhook dispatcher and OAuth2 partner connectors.',
            'status' => 'in_progress',
            'priority' => 'medium',
            'due_date' => now()->addDays(9)->toDateString(),
            'owner_id' => $arjun->id,
        ]);
        $api->members()->sync([$arjun->id, $marcus->id]);

        $dbMig = Project::create([
            'name' => 'Database Migration',
            'description' => 'Zero-downtime MySQL schema consolidation and query optimization.',
            'status' => 'completed',
            'priority' => 'high',
            'due_date' => now()->subDays(3)->toDateString(),
            'owner_id' => $arjun->id,
        ]);
        $dbMig->members()->sync([$arjun->id, $elena->id]);

        $security = Project::create([
            'name' => 'Security Audit',
            'description' => 'Role-based access validation, session hardening, and dependency audit.',
            'status' => 'at_risk',
            'priority' => 'high',
            'due_date' => now()->addDays(2)->toDateString(),
            'owner_id' => $arjun->id,
        ]);
        $security->members()->sync([$arjun->id, $sora->id]);

        $marketing = Project::create([
            'name' => 'Marketing Dashboard',
            'description' => 'Attribution funnel reporting and weekly campaign export.',
            'status' => 'not_started',
            'priority' => 'low',
            'due_date' => now()->addDays(35)->toDateString(),
            'owner_id' => $sora->id,
        ]);
        $marketing->members()->sync([$sora->id, $elena->id]);

        $t1 = Task::create([
            'project_id' => $web->id,
            'title' => 'Finalize hero typography and color tokens',
            'description' => 'Align Plus Jakarta Sans headings and neutral slate contrast.',
            'status' => 'done',
            'priority' => 'medium',
            'assignee_id' => $sora->id,
            'created_by_id' => $elena->id,
            'due_date' => now()->subDays(2)->toDateString(),
            'position' => 0,
        ]);

        Task::create([
            'project_id' => $web->id,
            'title' => 'Build responsive navigation drawer',
            'description' => 'Implement Bootstrap 5 offcanvas sidebar for tablet and mobile.',
            'status' => 'review',
            'priority' => 'high',
            'assignee_id' => $marcus->id,
            'created_by_id' => $elena->id,
            'due_date' => now()->addDays(1)->toDateString(),
            'position' => 0,
        ]);

        Task::create([
            'project_id' => $mobile->id,
            'title' => 'Implement push deadline notification handler',
            'description' => 'Route deep links directly to the task details drawer.',
            'status' => 'in_progress',
            'priority' => 'high',
            'assignee_id' => $marcus->id,
            'created_by_id' => $elena->id,
            'due_date' => now()->addDays(2)->toDateString(),
            'position' => 0,
        ]);

        Task::create([
            'project_id' => $api->id,
            'title' => 'Deploy webhook signature verification',
            'description' => 'Enforce HMAC-SHA256 replay protection.',
            'status' => 'done',
            'priority' => 'high',
            'assignee_id' => $arjun->id,
            'created_by_id' => $arjun->id,
            'due_date' => now()->subDays(4)->toDateString(),
            'position' => 1,
        ]);

        Task::create([
            'project_id' => $dbMig->id,
            'title' => 'Validate foreign key cascade integrity',
            'description' => 'Confirm project deletion removes orphaned tasks cleanly.',
            'status' => 'done',
            'priority' => 'high',
            'assignee_id' => $arjun->id,
            'created_by_id' => $arjun->id,
            'due_date' => now()->subDays(5)->toDateString(),
            'position' => 2,
        ]);

        $overdue = Task::create([
            'project_id' => $security->id,
            'title' => 'Rotate staging service account tokens',
            'description' => 'Immediate action required before external review.',
            'status' => 'in_progress',
            'priority' => 'high',
            'assignee_id' => $arjun->id,
            'created_by_id' => $elena->id,
            'due_date' => now()->subDays(1)->toDateString(),
            'position' => 1,
        ]);

        Task::create([
            'project_id' => $security->id,
            'title' => 'Audit admin RBAC middleware guards',
            'description' => 'Verify 403 responses for non-admin sessions.',
            'status' => 'todo',
            'priority' => 'high',
            'assignee_id' => $arjun->id,
            'created_by_id' => $elena->id,
            'due_date' => now()->addDays(1)->toDateString(),
            'position' => 0,
        ]);

        Task::create([
            'project_id' => $marketing->id,
            'title' => 'Define attribution funnel KPIs',
            'description' => 'Coordinate conversion window definitions.',
            'status' => 'backlog',
            'priority' => 'low',
            'assignee_id' => $sora->id,
            'created_by_id' => $sora->id,
            'due_date' => now()->addDays(15)->toDateString(),
            'position' => 0,
        ]);

        TaskComment::create([
            'task_id' => $t1->id,
            'author_id' => $elena->id,
            'body' => 'Typography scale looks crisp across desktop and tablet.',
        ]);

        Notification::create([
            'user_id' => $elena->id,
            'type' => 'deadline',
            'title' => 'Overdue Task: Rotate staging service account tokens',
            'message' => 'Security Audit task was due yesterday.',
            'related_project_id' => $security->id,
            'related_task_id' => $overdue->id,
            'is_read' => false,
        ]);

        ActivityLog::create([
            'actor_id' => $elena->id,
            'action' => 'initialized',
            'entity_type' => 'workspace',
            'entity_title' => 'TaskFlow Workspace',
        ]);
    }
}
