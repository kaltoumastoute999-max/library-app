@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Welcome, {{ $user->name }}</h2>

    <h4>Your Information</h4>
    <p>Email: {{ $user->email }}</p>
    @if($user->cv)
        <p>CV: <a href="{{ asset('storage/'.$user->cv) }}" target="_blank">Download</a></p>
    @endif

    <h4>Books You Read</h4>
    <ul>
        @foreach($books as $book)
            <li>{{ $book->title }} ({{ $book->category }})</li>
        @endforeach
    </ul>

    <h4>Manage Your Books</h4>
    <a href="{{ route('manage') }}" class="btn btn-primary mb-3">Go to Manage Books</a>
</div>
@endsection
