<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // get logged-in user
        $books = $user->books; // books user has read (requires relationship)
        return view('dashboard', compact('user', 'books'));
    }
}
