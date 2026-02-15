@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Book</h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="{{ $book->category }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" value="{{ $book->genre }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $book->price }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Summary</label>
            <textarea name="summary" class="form-control" rows="3">{{ $book->summary }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
            @if($book->image)
                <img src="{{ asset('storage/'.$book->image) }}" alt="{{ $book->title }}" width="120" class="mt-2">
            @endif
        </div>

        <button type="submit" class="btn btn-warning">Update Book</button>
        <a href="{{ route('manage') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
