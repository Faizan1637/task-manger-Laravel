@extends('layouts.app', ['title' => 'New task'])

@section('content')
    <h1>New task</h1>
    <form class="stack" method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data">
        @include('tasks._form')
    </form>
@endsection
