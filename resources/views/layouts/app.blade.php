<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Task Manager' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('tasks.index') }}">Task Manager</a>
        <a class="button" href="{{ route('tasks.create') }}">New task</a>
    </header>

    <main class="wrap">
        @if (session('success'))
            <p class="flash" role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
