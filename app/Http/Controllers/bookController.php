<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books = $query->paginate(10);

        return view('index', compact('books')); 
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('show', compact('book')); 
    }

    public function manage()
    {
        $books = Book::all();
        return view('manage', compact('books')); 
    }

    public function create()
    {
        return view('create'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'author'  => 'required|string|max:255',
            'category'=> 'nullable|string|max:255',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title','author','category']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book = Book::create($data);

        // Rediriger vers la vue confirm directement
        return redirect()->route('confirm', $book->id);
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('edit', compact('book')); 
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title'   => 'required|string|max:255',
            'author'  => 'required|string|max:255',
            'category'=> 'nullable|string|max:255',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title','author','category']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('manage')->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('manage')->with('success', 'Book deleted successfully!');
    }

    // Page de confirmation
    public function confirm($id)
    {
        $book = Book::findOrFail($id);
        return view('confirm', compact('book')); // vue confirm.blade.php
    }
}
