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

        .create-task-toggle {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 0.5rem;
            width: 100%;
            max-width: 600px;
            margin-bottom: 1rem;
        }

        .toggle-header {
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .toggle-header h2 {
            margin: 0;
            display: flex;
            align-items: center;
        }

        .toggle-header .arrow {
            display: inline-block;
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        /* Rotate arrow when open */
        .create-task-toggle[open] .arrow {
            transform: rotate(90deg);
        }

    </style>
</head>
<body>
<h1>Taskmanager</h1>
<details class="create-task-toggle">
    <summary class="toggle-header">
        <h2>Neue Aufgabe <span class="arrow">&#9654;</span></h2>
    </summary>

    <div class="create-task">
        <form class="new-task-form" method="POST" action="{{ route('tasks.create') }}">
            @csrf
            <input type="text" name="title" placeholder="Neuer Task..." required>
            <input type="text" name="description" placeholder="Beschreibung der neuen Aufgabe...">
            <button class="submit-btn" type="submit">Hinzufügen</button>
        </form>
    </div>
</details>
<div class="task-list">
    @foreach($tasks as $task)
        <div class="task">
            {{--            <h3>
                            {{$task->getTitle()->asString()}}
                        </h3>
                        <p>
                            {{ optional($task->getDescription())->asString() }}
                        </p>
                        <p>
                            {{ $task->getStatusLabel()->asString() }}
                        </p>--}}
            <form method="POST" action="{{ route('tasks.edit', $task->getId()->asInt()) }}">
                @csrf
                @method('PUT')

                <input type="text" name="title" value="{{ $task->getTitle()->asString() }}">
                <input type="text" name="description" value="{{ optional($task->getDescription())->asString() }}">

                <button type="submit">Speichern</button>
            </form>

            <div class="actions">
                <form method="POST" action="{{ route('tasks.edit', $task->getId()->asInt()) }}">
                    @csrf
                    @method('PATCH')
                    <button title="Status ändern">
                        @if($task->statusAsString() === 'open')
                            ➡️
                        @elseif($task->statusAsString() === 'in progress')
                            🔄
                        @else
                            ✅
                        @endif
                    </button>
                </form>


                <form method="POST" action="{{ route('tasks.destroy', $task->getId()->asInt()) }}">
                    @csrf
                    @method('DELETE')
                    <button title="Löschen">🗑️</button>
                </form>
            </div>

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
    @if ($tasks->hasPages())
        {{ $tasks->links() }}
    @endif
</div>
</body>
</html>
