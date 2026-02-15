@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="overlay"></div>
    <div class="content">
        <h1 class="display-4 fw-bold">Browse Our Collection</h1>
        <p class="lead">Find books by category, author, or explore new arrivals.</p>
    </div>
</div>

<div class="container mt-5">
    <!-- Filter -->
    <div class="mb-4">
        <form method="GET" action="/books" class="d-flex">
            <select name="category" class="form-select me-2" style="max-width:200px;">
                <option value="">All Categories</option>
                <option value="Fiction" {{ request('category') == 'Fiction' ? 'selected' : '' }}>Fiction</option>
                <option value="Non-Fiction" {{ request('category') == 'Non-Fiction' ? 'selected' : '' }}>Non-Fiction</option>
                <option value="Science" {{ request('category') == 'Science' ? 'selected' : '' }}>Science</option>
                <option value="History" {{ request('category') == 'History' ? 'selected' : '' }}>History</option>
                <option value="Fantasy" {{ request('category') == 'Fantasy' ? 'selected' : '' }}>Fantasy</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <!-- Books Grid -->
    <div class="row">
        @forelse($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="{{ asset('storage/images/books/' . $book->image) }}" 
                     class="card-img-top" 
                     alt="{{ $book->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="card-text">Category: {{ $book->category }}</p>
                    <p class="card-text fw-bold">${{ number_format($book->price, 2) }}</p>
                </div>
            </div>
        </div>
        @empty
        <p>No books found.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $books->links() }}
    </div>
</div>
@endsection
