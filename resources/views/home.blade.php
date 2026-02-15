@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="overlay"></div>
    <div class="content">
        <h1 class="display-4 fw-bold">Discover Your Next Favorite Book</h1>
        <p class="lead">
            Manage your library collection with ease. Track borrowed books, explore new titles, 
            and keep your reading journey organized.
        </p>
        <a href="/register" class="btn btn-primary btn-lg">Get Started</a>
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">Browse Books</a>
    </div>
</div>

<div class="container stats mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="stat-box">
                <h2>2,500+</h2>
                <p>Books</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <h2>500+</h2>
                <p>Members</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <h2>24/7</h2>
                <p>Access</p>
            </div>
        </div>
    </div>
</div>

<!-- Nouvelle section Featured Books -->
<div class="container mt-5">
    <h3 class="text-center mb-4">Featured Books</h3>
    <div class="d-flex justify-content-center gap-3">
        @if(isset($books) && $books->count() > 0)
            @foreach($books as $book)
                <div class="card" style="width: 150px;">
                    @if($book->image)
                        <img src="{{ asset('storage/'.$book->image) }}" class="card-img-top" alt="{{ $book->title }}">
                    @endif
                    <div class="card-body text-center">
                        <h6 class="card-title">{{ Str::limit($book->title, 20) }}</h6>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-info">Voir plus</a>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-center text-muted">No featured books available.</p>
        @endif
    </div>
</div>

<!-- Citation inspirante -->
<div class="quote-box mt-5 p-3 text-center" style="background:#8f8686; border-left:4px solid #007bff;">
    <em>"Un livre est une fenêtre par laquelle on s’évade." – Julien Green</em>
</div>
@endsection
