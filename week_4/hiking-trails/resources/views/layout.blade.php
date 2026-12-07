<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hiking Trails</title>
</head>
<body>
<nav>
    <a href="{{ route('mountains.index') }}">Mountains</a> |
    <a href="{{ route('trails.index') }}">Trails</a>
</nav>

@if (session('success'))
    <div>{{ session('success') }}</div>
@endif

@yield('content')
</body>
</html>
