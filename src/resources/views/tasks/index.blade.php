@extends('layouts.app')
@section('content')
    <h1>📝 Taskmanager</h1>

    {{-- Erfolg / Fehler --}}
    @if(session('success'))
        <article class="success">
            {{ session('success') }}
        </article>
    @endif

    @if($errors->any())
        <article class="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </article>
    @endif

    {{-- Neue Aufgabe --}}
    <details>
        <summary><strong>Neue Aufgabe</strong></summary>
        <form method="POST" action="{{ route('tasks.create') }}">
            @csrf
            <label>
                Titel:
                <input type="text" name="title" placeholder="Titel der Aufgabe" required>
            </label>

            <label>
                Beschreibung:
                <input type="text" name="description" placeholder="Beschreibung (optional)">
            </label>

            <button type="submit">Hinzufügen</button>
        </form>
    </details>

    {{-- Aufgabenliste --}}
    <section style="margin-top: 2rem;">
        @foreach($tasks as $task)
            <x-task-item :task="$task"/>
        @endforeach

        {{ $tasks->links('vendor.pagination.custom') }}
    </section>
@endsection
