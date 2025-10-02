<!DOCTYPE html>
<html>
<head>
    <title>Task-Manager</title>
</head>
<body>
<h1>Task-Manager</h1>
<nav>Todo Navi</nav>
<p>Aktuelle Tasks:</p>
<a href="/add">create</a>
todo - layout
todo - layouts/template nutzen
<div class="container">
    <h1>Alle Tasks</h1>

    @forelse ($tasks as $task)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $task['title'] }}</h5>
                <p class="card-text">{{ $task['description'] }}</p>
                <small class="text-muted">Task ID: {{ $task['id'] }}</small>
            </div>
        </div>
    @empty
        <p>Keine Tasks vorhanden.</p>
    @endforelse
</div>

</body>
</html>
