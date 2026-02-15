<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = [
            ['id' => 1, 'name' => 'Jane Austen', 'bio' => 'Classic novelist', 'photo' => 'jane.jpg'],
            ['id' => 2, 'name' => 'George Orwell', 'bio' => 'Author of 1984', 'photo' => 'orwell.jpg'],
        ];

        return view('authors', compact('authors'));
    }
}
