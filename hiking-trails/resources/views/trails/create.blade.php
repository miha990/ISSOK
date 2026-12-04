@extends('layout')

@section('content')
    <h1>Create New Trail</h1>

    <form action="{{ route('trails.store') }}" method="POST">
        @csrf
        @include('trails._form')
        <div>
            <button type="submit">Create Trail</button>
        </div>
    </form>

    <a href="{{ route('trails.index') }}">Back to Trails</a>
@endsection
