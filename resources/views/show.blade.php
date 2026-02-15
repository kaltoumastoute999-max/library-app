@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $book->title }}</h2>

    <style>
        .book-image {
            width: 200px;       /* largeur fixe */
            height: 280px;      /* hauteur fixe */
            object-fit: cover;  /* garde les proportions sans déformer */
            border-radius: 6px;
            display: block;
            margin: 0 auto 15px auto; /* centré et avec marge en bas */
        }
    </style>

    @if($book->image)
        <img src="{{ asset('storage/'.$book->image) }}" 
             alt="{{ $book->title }}" 
             class="book-image">
    @endif

    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Category:</strong> {{ $book->category }}</p>
    <p><strong>Genre:</strong> {{ $book->genre }}</p>
    <p><strong>Price:</strong> {{ $book->price }}</p>

    <h4>Résumé</h4>
    <p>{{ $book->summary }}</p>

    <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to list</a>
</div>
@endsection
