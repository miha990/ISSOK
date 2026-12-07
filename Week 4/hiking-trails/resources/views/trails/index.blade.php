@extends('layout')

@section('content')
    <h1>Trails</h1>

    <form method="GET" action="{{ route('trails.index') }}">
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty">
            <option value="">All</option>
            @foreach (\App\Enums\TrailDifficultyEnum::cases() as $difficulty)
                <option value="{{ $difficulty->value }}" @selected(request('difficulty') === $difficulty->value)>
                    {{ ucfirst($difficulty->value) }}
                </option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <a href="{{ route('trails.create') }}">
        <button>Create Trail</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Difficulty</th>
            <th>Mountain</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($trails as $trail)
            <tr>
                <td>{{ $trail->name }}</td>
                <td>{{ ucfirst($trail->difficulty->value) }}</td>
                <td>{{ $trail->mountain->name }}</td>
                <td>
{{--                    <a href="{{ route('trails.show', $trail->id) }}">View</a>--}}

                    <a href="{{ route('trails.edit', $trail->id) }}">Edit</a>

                    <form action="{{ route('trails.destroy', $trail->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this trail?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div>
        {{ $trails->links() }}
    </div>
@endsection
