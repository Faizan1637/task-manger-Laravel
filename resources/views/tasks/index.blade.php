@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tasks</h1>
            <p class="lede">Keep a short list of what needs doing, and attach a receipt when a task has one.</p>
        </div>
    </div>

    @if ($tasks->isEmpty())
        <section class="empty">
            <h2>No tasks yet</h2>
            <p>Create the first one, with or without an image.</p>
            <a class="button" href="{{ route('tasks.create') }}">Create a task</a>
        </section>
    @else
        <ul class="task-list">
            @foreach ($tasks as $task)
                <li class="task-card">
                    <div>
                        <p class="status status-{{ $task->status->value }}">{{ $task->status->label() }}</p>
                        <h2><a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a></h2>
                        @if ($task->description)
                            <p class="excerpt">{{ \Illuminate\Support\Str::limit($task->description, 140) }}</p>
                        @endif
                    </div>
                    <div class="card-side">
                        @if ($task->receipt_path)
                            <img class="thumb" src="{{ asset('storage/'.$task->receipt_path) }}" alt="">
                        @endif
                        <a class="button secondary" href="{{ route('tasks.edit', $task) }}">Edit</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
