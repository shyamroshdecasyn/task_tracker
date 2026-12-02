<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        // Site-wide totals
        $totalUsers = User::count();
        $totalProjects = \App\Models\Project::count();
        $totalTasks = Task::count();

        $completedTasks = Task::where('is_completed', true)->count();

        $incompleteTasks = Task::where('is_completed', false)->count();

        $overdueTasks = Task::where('is_completed', false)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today()->toDateString())
            ->count();

        // Show 10 users per page, with their projects and each project's tasks
        $users = User::query()
            ->select(['id', 'name', 'email', 'is_admin', 'created_at'])
            ->with([
                'projects' => function ($projectQuery) {
                    $projectQuery
                        ->select(['id', 'user_id', 'name', 'description'])
                        ->with([
                            'tasks' => function ($taskQuery) {
                                $taskQuery
                                    ->select([
                                        'id',
                                        'project_id',
                                        'title',
                                        'description',
                                        'is_completed',
                                        'due_date',
                                        'created_at',
                                    ])
                                    ->latest();
                            },
                        ]);
                },
            ])
            ->orderBy('name')
            ->paginate(5);

        // Tasks whose project has no user owner, or that have no project
        $unassignedTasks = Task::query()
            ->with('project:id,name')
            ->where(function ($query) {
                $query->whereNull('project_id')
                    ->orWhereHas('project', function ($projectQuery) {
                        $projectQuery->whereNull('user_id');
                    });
            })
            ->latest()
            ->paginate(
                5,
                ['id', 'project_id', 'title', 'is_completed', 'due_date', 'created_at'],
                'unassigned_page'
            );

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalProjects' => $totalProjects,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'incompleteTasks' => $incompleteTasks,
            'overdueTasks' => $overdueTasks,
            'users' => $users,
            'unassignedTasks' => $unassignedTasks,
        ]);
    }
}