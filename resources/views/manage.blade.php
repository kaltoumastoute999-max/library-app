@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Manage Books</h2>

    <a href="{{ route('create') }}" class="btn btn-success mb-3 custom-btn">
        ➕ Add New Book
    </a>

    <style>
        .custom-btn {
            font-weight: bold;
            font-size: 0.95rem;
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .custom-btn:hover {
            background-color: #218838; /* vert plus foncé */
            color: #fff;
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Genre</th>
                <th>Price</th>
                <th>Borrowed?</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>
                    @if($book->image)
                        <img src="{{ asset('storage/'.$book->image) }}" alt="{{ $book->title }}" width="60" height="80" style="object-fit:cover;">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category }}</td>
                <td>{{ $book->genre }}</td>
                <td>{{ $book->price }}</td>
                <td>{{ $book->is_borrowed ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-info">Voir plus</a>
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
