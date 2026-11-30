@extends('layouts.app', ['title' => 'Edit task'])

@section('content')
    <h1>Edit task</h1>
    <form class="stack" method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">
        @include('tasks._form')
    </form>
@endsection
