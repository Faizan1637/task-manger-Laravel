@extends('layouts.app', ['title' => $task->title])

@section('content')
    <p class="status status-{{ $task->status->value }}">{{ $task->status->label() }}</p>
    <h1>{{ $task->title }}</h1>

    @if ($task->description)
        <p class="notes">{{ $task->description }}</p>
    @else
        <p class="hint">No notes.</p>
    @endif

    @if ($task->receipt_path)
        <figure class="receipt">
            <img src="{{ asset('storage/'.$task->receipt_path) }}" alt="Receipt for {{ $task->title }}">
        </figure>
    @endif

    <div class="actions">
        <a class="button" href="{{ route('tasks.edit', $task) }}">Edit</a>
        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
            @csrf
            @method('DELETE')
            <button class="danger" type="submit">Delete</button>
        </form>
        <a class="button secondary" href="{{ route('tasks.index') }}">Back to tasks</a>
    </div>
@endsection
