@extends('layouts.app')
@section('content')
    <h1>Taskmanager</h1>

    {{-- Erfolg / Fehler --}}
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Neue Aufgabe --}}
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

    {{-- Aufgabenliste --}}
    <div class="task-list">
        @foreach($tasks as $task)
            <x-task-item :task="$task"/>
        @endforeach

        {{ $tasks->links() }}
    </div>
@endsection
