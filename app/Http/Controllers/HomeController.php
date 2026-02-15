<?php

namespace App\Http\Controllers;

use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        // Récupérer quelques livres pour la section "Featured Books"
        $books = Book::take(3)->get();

        return view('home', compact('books'));
    }
}
