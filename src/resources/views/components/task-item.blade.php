@props(['task'])

@php
    $id = $task->getId();
    $title = $task->getTitle();
    $description = $task->getDescription();
    $status = $task->getStatus();
    $label = $task->getStatusLabel();
@endphp

<div class="task">
    {{-- Titel | Beschreibung bearbeiten --}}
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
            {{$label}}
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
