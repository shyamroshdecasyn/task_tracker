<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $project = $request->user()
            ->projects()
            ->where('name', 'Task Tracker')
            ->firstOrFail();

        $totalTasks = $project->tasks()->count();

        $completedTasks = $project->tasks()
            ->where('is_completed', true)
            ->count();

        $incompleteTasks = $project->tasks()
            ->where('is_completed', false)
            ->count();

        $overdueTasks = $project->tasks()
            ->where('is_completed', false)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->count();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,completed,incomplete'],
        ]);

        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? 'all';

        $tasksQuery = $project->tasks();

        if ($search !== '') {
            $tasksQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status === 'completed') {
            $tasksQuery->where('is_completed', true);
        } elseif ($status === 'incomplete') {
            $tasksQuery->where('is_completed', false);
        }

        $tasks = $tasksQuery
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('hello', [
            'trackerName' => $project->name,
            'tasks' => $tasks,
            'search' => $search,
            'status' => $status,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'incompleteTasks' => $incompleteTasks,
            'overdueTasks' => $overdueTasks,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $project = $request->user()
            ->projects()
            ->where('name', 'Task Tracker')
            ->firstOrFail();

        $project->tasks()->create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task added successfully.');
    }

    public function edit(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        return view('tasks.edit', [
            'task' => $task,
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function toggle(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $task->update([
            'is_completed' => ! $task->is_completed,
        ]);

        $message = $task->is_completed
            ? 'Task marked complete.'
            : 'Task marked incomplete.';

        return redirect()
            ->route('tasks.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted.');
    }

    private function authorizeTask(Request $request, Task $task): void
    {
        abort_unless(
            $request->user()
                ->projects()
                ->whereKey($task->project_id)
                ->exists(),
            403
        );
    }
}


























