@extends('layout')

@section('content')
    <h1>Edit Trail</h1>

    <form action="{{ route('trails.update', $trail->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('trails._form')
        <div>
            <button type="submit">Update Trail</button>
        </div>
    </form>

    <a href="{{ route('trails.index') }}">Back to Trails</a>
@endsection
