<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Minimal Taskmanager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --primary: #333;
            --accent: #007bff;
            --bg: #f9f9f9;
            --done: #28a745;
        }

        body {
            font-family: sans-serif;
            margin: 0;
            padding: 2rem;
            background: var(--bg);
            color: var(--primary);
        }

        h1 {
            margin-bottom: 1rem;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .task {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: white;
            border-radius: 5px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .description.done {
            text-decoration: line-through;
            color: gray;
        }

        form {
            display: inline;
        }

        .actions button {
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
            margin-left: 0.5rem;
        }

        .actions button:hover {
            text-decoration: underline;
        }

        .new-task-form {
            margin-top: 2rem;
        }

        input[type="text"] {
            padding: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 60%;
        }

        button.submit-btn {
            padding: 0.5rem 1rem;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 1rem;
        }

        button.submit-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<h1>Taskmanager</h1>

<div class="task-list">
    @foreach($tasks as $task)
        <div class="task">
            <h2>
                {{ $task['title']}}
            </h2>
            <p>
                {{ $task['description']}}
            </p>


            {{--            <div class="description {{ $task->status === 'done' ? 'done' : '' }}">
                            {{ $task->description }}
                        </div>
                        <div class="actions">
                            <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                @csrf
                                @method('PATCH')
                                <button title="Status ändern">
                                    @if($task->status === 'done')
                                        🔄
                                    @else
                                        ✅
                                    @endif
                                </button>
                            </form>
                            <form method="GET" action="{{ route('tasks.edit', $task) }}">
                                <button title="Bearbeiten">✏️</button>
                            </form>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                @csrf
                                @method('DELETE')
                                <button title="Löschen">🗑️</button>
                            </form>
                        </div>--}}
        </div>
    @endforeach
</div>

{{--<form class="new-task-form" method="POST" action="{{ route('tasks.store') }}">
    @csrf
    <input type="text" name="description" placeholder="Neuer Task..." required>
    <button class="submit-btn" type="submit">Hinzufügen</button>
</form>--}}
</body>
</html>
