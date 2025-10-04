@props(['task'])

@php
    $id = $task->getId()->asInt();
    $title = e($task->getTitle()->asString());
    $description = optional($task->getDescription())?->asString();
    $status = $task->statusAsString();
@endphp

<div class="task">
    {{-- Titel / Beschreibung bearbeiten --}}
    <form method="POST" action="{{ route('tasks.edit', $id) }}">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $title }}">
        <input type="text" name="description" value="{{ $description }}">
        <button type="submit">Speichern</button>
    </form>

    <div class="actions">
        {{-- Status ändern --}}
        <form method="POST" action="{{ route('tasks.status', $id) }}">
            @csrf
            @method('PATCH')
            <button title="Status ändern" aria-label="Status ändern">
                @if($status === 'open')
                    ➡️
                @elseif($status === 'in progress')
                    🔄
                @else
                    ✅
                @endif
            </button>
        </form>

        {{-- Löschen --}}
        <form method="POST" action="{{ route('tasks.delete', $id) }}">
            @csrf
            @method('DELETE')
            <button title="Löschen" aria-label="Aufgabe löschen">🗑️</button>
        </form>
    </div>
</div>
