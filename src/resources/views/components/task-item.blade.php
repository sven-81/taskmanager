@props(['task'])

@php
    $id = $task->getId();
    $title = $task->getTitle();
    $description = $task->getDescription();
    $status = $task->getStatus()->value;
    $label = $task->getStatusLabel();
@endphp

<article>
    {{-- Edit-Formular --}}
    <form method="POST" action="{{ route('tasks.edit', $id) }}">
        @csrf
        @method('PUT')

        <label>
            Titel:
            <input type="text" name="title" value="{{ $title }}">
        </label>

        <label>
            Beschreibung:
            <input type="text" name="description" value="{{ $description }}">
        </label>

        <button type="submit">Speichern</button>
    </form>

    {{-- Aktionen: Status ändern & Löschen --}}
    <div class="edit-buttons">
        {{-- Status --}}
        <form method="POST" action="{{ route('tasks.status', $id) }}">
            @csrf
            @method('PATCH')
            <button title="Status ändern">
                {{ $label }}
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
            <button class="secondary" title="Löschen">🗑️</button>
        </form>
    </div>
</article>
