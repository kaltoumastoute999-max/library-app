<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::view('/authors', 'authors');
Route::view('/events', 'events');
Route::view('/membership', 'membership');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'store'])->name('register');

Route::get('/login', [LoginController::class, 'showForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Books Routes
|--------------------------------------------------------------------------
*/
// Liste publique
Route::get('/books', [BookController::class, 'index'])->name('books.index');
// Détails
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');
// Gestion admin
Route::get('/manage', [BookController::class, 'manage'])->name('manage');
// Formulaire création
Route::get('/books/create', [BookController::class, 'create'])->name('create');
// Enregistrer
Route::post('/books', [BookController::class, 'store'])->name('books.store');
// Formulaire édition
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
// Update
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
// Supprimer
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');
// Confirmation après ajout
Route::get('/books/{id}/confirm', [BookController::class, 'confirm'])->name('confirm');

/*
|--------------------------------------------------------------------------
| Posts
|--------------------------------------------------------------------------
*/
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
