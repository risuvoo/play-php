<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
</head>

<body>
    <h1>All Tasks:</h1>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @foreach ($tasks as $task)
        <p>
            <a href="{{ route('tasks.show', $task['id']) }}">
                {{ $task['title'] }} <a
                    href="{{ route('tasks.edit', ['id' => $task['id'], 'title' => $task['title']]) }}">edit</a>
            </a>
        </p>
    @endforeach
</body>

</html>
