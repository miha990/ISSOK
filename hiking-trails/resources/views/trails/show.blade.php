@extends('layout')

@section('content')
    <h1>{{ $trail->name }}'s Details</h1>

    <table border="1">
        <tr>
            <th>Name</th>
            <td>{{ $trail->name }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $trail->description }}</td>
        </tr>
        <tr>
            <th>Difficulty</th>
            <td>{{ ucfirst($trail->difficulty->value) }}</td>
        </tr>
        <tr>
            <th>Mountain</th>
            <td>
                <a href="{{ route('mountains.show', $trail->mountain->id) }}">
                    {{ $trail->mountain->name }}
                </a>
            </td>
        </tr>
        <tr>
            <th>Recommended Equipment</th>
            <td>{{ $trail->recommended_equipment }}</td>
        </tr>
    </table>

    <a href="{{ route('trails.index') }}">Back to Trails</a>
@endsection
