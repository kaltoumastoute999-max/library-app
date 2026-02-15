@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Books List</h2>

    <style>
        .books-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* centre les cartes */
            gap: 12px;
        }
        .book-card {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 6px;
            width: 140px;          /* largeur réduite */
            padding: 8px;
            text-align: center;
            font-size: 0.75rem;    /* texte plus petit */
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .book-card img {
            width: 100%;
            height: 100px;         /* image plus petite */
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 6px;
        }
        .book-card h5 {
            font-size: 0.8rem;
            margin: 4px 0;
             color: #000;           /* couleur noire */
            font-weight: bold; 
        }
        .book-card .author {
            font-size: 0.7rem;
            color: #555;
            margin-bottom: 4px;
        }
        .book-card .summary {
            font-size: 0.7rem;
            color: #180e0e;
            margin-bottom: 6px;
        }
        .book-card .btn-more {
            display: inline-block;
            padding: 3px 6px;
            font-size: 0.7rem;
            background: #007bff;
            color: white;
            border-radius: 3px;
            text-decoration: none;
        }
        .book-card .btn-more:hover {
            background: #0056b3;
        }
    </style>

    <div class="books-grid">
        @foreach($books as $book)
        <div class="book-card">
            @if($book->image)
                <img src="{{ asset('storage/'.$book->image) }}" alt="{{ $book->title }}">
            @else
                <img src="{{ asset('images/default-book.png') }}" alt="Default image">
            @endif

            <h5>{{ Str::limit($book->title, 20) }}</h5>
            <p class="author">{{ $book->author }}</p>
            <p class="summary">{{ Str::limit($book->summary, 40) }}</p>

            <a href="{{ route('books.show', $book->id) }}" class="btn-more">Voir plus</a>
        </div>
        @endforeach
    </div>
</div>
@endsection
