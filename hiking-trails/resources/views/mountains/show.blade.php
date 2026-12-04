@extends('layout')

@section('content')
    <h1>{{ $mountain->name }}'s Details</h1>

    <table border="1">
        <tr>
            <th>Name</th>
            <td>{{ $mountain->name }}</td>
        </tr>
    </table>

    <h2>Trails</h2>
    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Difficulty</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($mountain->trails as $trail)
            <tr>
                <td>
                    <a href="{{ route('trails.show', $trail->id) }}">
                        {{ $trail->name }}
                    </a>
                </td>
                <td>{{ ucfirst($trail->difficulty->value) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('mountains.index') }}">Back to Mountains</a>
@endsection
