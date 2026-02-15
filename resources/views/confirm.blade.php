@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h2 class="mb-4 text-success">Book Added Successfully!</h2>

    <div class="card mx-auto" style="width: 18rem;">
        @if($book->image)
            <img src="{{ asset('storage/'.$book->image) }}" class="card-img-top" alt="{{ $book->title }}">
        @endif
        <div class="card-body">
            <h5 class="card-title">{{ $book->title }}</h5>
            <p class="card-text"><strong>Author:</strong> {{ $book->author }}</p>
            <p class="card-text"><strong>Category:</strong> {{ $book->category }}</p>
            <p class="card-text"><strong>Price:</strong> {{ $book->price ?? 'N/A' }}</p>
            <p class="card-text"><strong>Summary:</strong> {{ $book->summary ?? 'No summary available' }}</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('manage') }}" class="btn btn-primary">Back to Manage Books</a>
        <a href="{{ route('books.show', $book->id) }}" class="btn btn-info">View Details</a>
    </div>
</div>
@endsection
