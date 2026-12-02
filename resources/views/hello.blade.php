<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $trackerName }} | Task Tracker</title>

    <style>
        :root {
            font-family: Arial, sans-serif;
            color: #000000;
            background: #878a90;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
        }

        button, input, textarea, select {
            font: inherit;
        }

        button, .button-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 12px;
            border: 0;
            border-radius: 8px;
            background: #4f5bd5;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .button-link:hover {
            background: #3e49bc;
        }

        .button-secondary {
            background: #f3f7ff;
            color: #000000;
        }

        .button-secondary:hover {
            background: #878a90;
        }

        .button-danger {
            background: #fff0ef;
            color: #a52820;
        }

        .button-danger:hover {
            background: #ffe1df;
        }

        .container {
            width: min(1120px, 100%);
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        h1, h2, p {
            margin-top: 0;
        }

        h1 {
            margin-bottom: 6px;
            font-size: clamp(26px, 4vw, 36px);
        }

        h2 {
            margin-bottom: 18px;
            font-size: 20px;
        }

        .subtitle, .muted {
            color: #000000;
        }

        .panel {
            margin-bottom: 22px;
            padding: 22px;
            border: 1px solid #e2e7f0;
            border-radius: 14px;
            background: #ced2d8;
            box-shadow: 0 6px 20px rgb(31 45 75 / 5%);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 18px;
            border: 1px solid #e2e7f0;
            border-radius: 12px;
            background: #cbc2c2;
        }

        .stat-card span {
            display: block;
            margin-bottom: 8px;
            color: #030405;
            font-size: 14px;
        }

        .stat-card strong {
            font-size: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: 700;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cfd6e3;
            border-radius: 8px;
            background: #fff;
            color: inherit;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #4f5bd5;
            outline: 3px solid rgb(79 91 213 / 15%);
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(180px, 1fr) 200px auto auto;
            align-items: end;
            gap: 12px;
        }

        .success-message {
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid #b7e4c7;
            border-radius: 9px;
            background: #e8f7ed;
            color: #176b3a;
        }

        .error-message {
            margin: 0;
            color: #b42318;
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e2e7f0;
            border-radius: 12px;
            background: #fff;
        }

        .task-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .task-table th, .task-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #e9edf4;
            vertical-align: top;
        }

        .task-table th {
            background: #f7f8fc;
            color: #000000;
            font-size: 12px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .task-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .task-title {
            min-width: 150px;
            font-weight: 700;
        }

        .task-description {
            min-width: 200px;
            max-width: 360px;
            color: #667085;
            white-space: pre-wrap;
        }

        .status {
            display: inline-block;
            margin-bottom: 8px;
            padding: 5px 9px;
            border-radius: 999px;
            background: #fff3d6;
            color: #805b00;
            font-size: 12px;
            font-weight: 700;
        }

        .status.completed {
            background: #dcf5e7;
            color: #176b3a;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 145px;
        }

        .row-actions form, .topbar form, .status-cell form {
            margin: 0;
        }

        .small-button {
            min-height: 32px;
            padding: 6px 9px;
            font-size: 12px;
        }

        .empty-cell {
            padding: 30px !important;
            color: #667085;
            text-align: center;
        }

        nav[role="navigation"] {
            margin-top: 18px;
        }

        @media (max-width: 700px) {
            body {
                padding: 20px 12px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>
<main class="container">
    <header class="topbar">
        <div>
            <h1>{{ $trackerName }}</h1>
            <p class="subtitle">Plan your work and keep track of progress.</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="button-secondary" type="submit">Log out</button>
        </form>
    </header>

    @if (session('success'))
        <div class="success-message" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="stats-grid" aria-label="Task summary">
        <article class="stat-card">
            <span>Total tasks</span>
            <strong>{{ $totalTasks }}</strong>
        </article>
        <article class="stat-card">
            <span>Completed</span>
            <strong>{{ $completedTasks }}</strong>
        </article>
        <article class="stat-card">
            <span>Incomplete</span>
            <strong>{{ $incompleteTasks }}</strong>
        </article>
        <article class="stat-card">
            <span>Overdue</span>
            <strong>{{ $overdueTasks }}</strong>
        </article>
    </section>

    <section class="panel">
        <h2>Add a task</h2>

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field full-width">
                    <label for="title">Task title</label>
                    <input
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        maxlength="255"
                        required
                    >
                    @error('title')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field full-width">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="due_date">Due date</label>
                    <input
                        id="due_date"
                        name="due_date"
                        type="date"
                        value="{{ old('due_date') }}"
                    >
                    @error('due_date')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label>&nbsp;</label>
                    <button type="submit">Add task</button>
                </div>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Find tasks</h2>

        <form class="filters" method="GET" action="{{ route('tasks.index') }}">
            <div class="field">
                <label for="search">Keyword</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Search title or description"
                >
                @error('search')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="status-filter">Status</label>
                <select id="status-filter" name="status">
                    <option value="all" @selected($status === 'all')>All tasks</option>
                    <option value="incomplete" @selected($status === 'incomplete')>Incomplete</option>
                    <option value="completed" @selected($status === 'completed')>Completed</option>
                </select>
                @error('status')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Apply</button>
            <a class="button-link button-secondary" href="{{ route('tasks.index') }}">Clear</a>
            @if (auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}">Admin dashboard</a>
            @endif
        </form>
    </section>

    <section>
        <h2>Tasks</h2>

        <div class="table-wrap">
            <table class="task-table">
                <thead>
                    <tr>
                        <th scope="col">Task</th>
                        <th scope="col">Description</th>
                        <th scope="col">Due date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td class="task-title">{{ $task->title }}</td>

                            <td class="task-description">
                                {{ $task->description ?: '—' }}
                            </td>

                            <td>{{ $task->due_date ?: '—' }}</td>

                            <td class="status-cell">
                                @if ($task->is_completed)
                                    <span class="status completed">Completed</span>
                                @else
                                    <span class="status">Incomplete</span>
                                @endif

                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button class="button-secondary small-button" type="submit">
                                        {{ $task->is_completed ? 'Reopen' : 'Complete' }}
                                    </button>
                                </form>
                            </td>

                            <td>
                                <div class="row-actions">
                                    <a class="button-secondary small-button"
                                       href="{{ route('tasks.edit', $task) }}">
                                        Edit    
                                    </a>
                                    <form method="POST"
                                          action="{{ route('tasks.destroy', $task) }}"
                                          onsubmit="return confirm('Delete this task?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="button-danger small-button" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="5">
                                No tasks match these filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $tasks->links() }}
    </section>
</main>
</body>
</html>