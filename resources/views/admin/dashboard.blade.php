<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Task Tracker</title>

    <style>
        :root {
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #f3f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 28px 16px;
        }

        button, a {
            font: inherit;
        }

        .container {
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        h1, h2, h3, h4, p {
            margin-top: 0;
        }

        h1 {
            margin-bottom: 6px;
            font-size: clamp(26px, 4vw, 36px);
        }

        h2 {
            margin-bottom: 16px;
            font-size: 21px;
        }

        h3 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        h4 {
            margin-bottom: 10px;
            font-size: 15px;
        }

        .muted {
            color: #64748b;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-actions form {
            margin: 0;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 13px;
            border: 0;
            border-radius: 8px;
            background: #334fc4;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background: #263da5;
        }

        .button-light {
            background: #e9eef8;
            color: #26344b;
        }

        .button-light:hover {
            background: #dce5f4;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 26px;
        }

        .stat {
            padding: 18px;
            border: 1px solid #e1e7f0;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 15px rgb(30 41 59 / 4%);
        }

        .stat-label {
            display: block;
            margin-bottom: 8px;
            color: #64748b;
            font-size: 14px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
        }

        .panel, .user-card {
            margin-bottom: 22px;
            padding: 22px;
            border: 1px solid #e1e7f0;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 4px 15px rgb(30 41 59 / 4%);
        }

        .user-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 12px;
        }

        .user-details {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin-bottom: 18px;
            color: #64748b;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            background: #e9eef8;
            color: #34425b;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-admin {
            background: #eee8ff;
            color: #5c36a5;
        }

        .project {
            margin-top: 16px;
            padding: 16px;
            border: 1px solid #e6ebf3;
            border-radius: 10px;
            background: #fafbfe;
        }

        .project-description {
            margin-bottom: 12px;
            color: #64748b;
            font-size: 14px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 11px 12px;
            border-bottom: 1px solid #e8edf4;
            vertical-align: top;
        }

        th {
            background: #f2f5fa;
            color: #526076;
            font-size: 12px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            background: #fff2d6;
            color: #815b00;
            font-size: 12px;
            font-weight: 700;
        }

        .status-complete {
            background: #ddf5e7;
            color: #176b3a;
        }

        .status-overdue {
            background: #ffe4e1;
            color: #a52820;
        }

        .empty {
            padding: 18px;
            color: #64748b;
            text-align: center;
        }

        .pagination {
            margin-top: 18px;
        }

        nav[role="navigation"] {
            margin-top: 16px;
        }

        @media (max-width: 760px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .topbar, .user-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .panel, .user-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
<main class="container">
    <header class="topbar">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="muted">Users, projects, tasks, and deadlines across the application.</p>
        </div>

        <div class="top-actions">
            <a class="button button-light" href="{{ route('tasks.index') }}">Task tracker</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button" type="submit">Log out</button>
            </form>
        </div>
    </header>

    <section class="stats" aria-label="Application totals">
        <article class="stat">
            <span class="stat-label">Users</span>
            <span class="stat-value">{{ $totalUsers }}</span>
        </article>

        <article class="stat">
            <span class="stat-label">Projects</span>
            <span class="stat-value">{{ $totalProjects }}</span>
        </article>

        <article class="stat">
            <span class="stat-label">All tasks</span>
            <span class="stat-value">{{ $totalTasks }}</span>
        </article>

        <article class="stat">
            <span class="stat-label">Completed</span>
            <span class="stat-value">{{ $completedTasks }}</span>
        </article>

        <article class="stat">
            <span class="stat-label">Incomplete</span>
            <span class="stat-value">{{ $incompleteTasks }}</span>
        </article>

        <article class="stat">
            <span class="stat-label">Overdue</span>
            <span class="stat-value">{{ $overdueTasks }}</span>
        </article>
    </section>

    <section>
        <h2>Users and their tasks</h2>

        @forelse ($users as $user)
            <article class="user-card">
                <div class="user-heading">
                    <div>
                        <h3>{{ $user->name }}</h3>
                        <span class="muted">{{ $user->email }}</span>
                    </div>

                    @if ($user->is_admin)
                        <span class="badge badge-admin">Admin</span>
                    @else
                        <span class="badge">User</span>
                    @endif
                </div>

                <div class="user-details">
                    <span>User ID: {{ $user->id }}</span>
                    <span>Joined: {{ $user->created_at->format('M j, Y') }}</span>
                    <span>Projects: {{ $user->projects->count() }}</span>
                </div>

                @forelse ($user->projects as $project)
                    <section class="project">
                        <h4>{{ $project->name }}</h4>

                        @if ($project->description)
                            <p class="project-description">{{ $project->description }}</p>
                        @endif

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col">Task</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Due date</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($project->tasks as $task)
                                        @php
                                            $isOverdue = ! $task->is_completed
                                                && $task->due_date
                                                && \Illuminate\Support\Carbon::parse($task->due_date)->lt(today());
                                        @endphp

                                        <tr>
                                            <td>{{ $task->title }}</td>
                                            <td>{{ $task->description ?: '—' }}</td>
                                            <td>
                                                @if ($task->due_date)
                                                    {{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M j, Y') }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                @if ($isOverdue)
                                                    <span class="status status-overdue">Overdue</span>
                                                @elseif ($task->is_completed)
                                                    <span class="status status-complete">Completed</span>
                                                @else
                                                    <span class="status">Incomplete</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="empty" colspan="4">This project has no tasks.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                @empty
                    <p class="empty">This user has no projects.</p>
                @endforelse
            </article>
        @empty
            <div class="panel empty">There are no users to display.</div>
        @endforelse

        <div class="pagination">
            {{ $users->links() }}
        </div>
    </section>

    <section class="panel">
        <h2>Tasks without an assigned user or project</h2>
        <p class="muted">
            These tasks are included in the overall task totals but cannot be listed under a user.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Task</th>
                        <th scope="col">Project</th>
                        <th scope="col">Due date</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($unassignedTasks as $task)
                        @php
                            $isOverdue = ! $task->is_completed
                                && $task->due_date
                                && \Illuminate\Support\Carbon::parse($task->due_date)->lt(today());
                        @endphp

                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->project?->name ?? 'No project' }}</td>
                            <td>
                                @if ($task->due_date)
                                    {{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M j, Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($isOverdue)
                                    <span class="status status-overdue">Overdue</span>
                                @elseif ($task->is_completed)
                                    <span class="status status-complete">Completed</span>
                                @else
                                    <span class="status">Incomplete</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="4">No unassigned tasks.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $unassignedTasks->links() }}
        </div>
    </section>
</main>
</body>
</html>