<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit task | Task Tracker</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            background: #878a90;
            color: hsl(0, 0%, 6%);
            font-family: Arial, sans-serif;
        }

        .container {
            width: min(640px, 100%);
            margin: 0 auto;
        }

        .panel {
            padding: 28px;
            border: 1px solid #e2e7f0;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 6px 20px rgb(31 45 75 / 5%);
        }

        h1 {
            margin: 0 0 8px;
        }

        .muted {
            margin: 0 0 24px;
            color: #ffffff;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            font-weight: 700;
        }

        input, textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #878a90;
            border-radius: 8px;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            border-color: #4f5bd5;
            outline: 3px solid rgb(79 91 213 / 15%);
        }

        .error {
            margin: 0;
            color: #b42318;
            font-size: 13px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: #4f5bd5;
            color: #fff;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background: #3e49bc;
        }

        .button-secondary {
            background: #edf0f7;
            color: #30394d;
        }

        .button-secondary:hover {
            background: #878a90 ;
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="panel">
            <h1>Edit task</h1>
            <p class="muted">Update the task details, then save your changes.</p>

            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="title">Task title</label>
                    <input
                        id="title"
                        name="title"
                        value="{{ old('title', $task->title) }}"
                        maxlength="255"
                        required
                    >
                    @error('title')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="due_date">Due date</label>
                    <input
                        id="due_date"
                        name="due_date"
                        type="date"
                        value="{{ old('due_date', $task->due_date) }}"
                    >
                    @error('due_date')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="actions">
                    <button class="button" type="submit">Save changes</button>
                    <a class="button button-secondary" href="{{ route('tasks.index') }}">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>