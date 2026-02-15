<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Optional: specify the table name if it's not "books"
    // protected $table = 'books';

    // Fields that are mass assignable
   protected $fillable = [
    'title',
    'author',
    'category',
    'genre',
    'price',
    'is_borrowed',
    'image',
    'summary',
];

    


    // Optional: cast certain fields to specific types
    protected $casts = [
        'price' => 'decimal:2',  // ensures price is treated as decimal
    ];

    // Optional: add relationships if needed, for example:
    // public function author() {
    //     return $this->belongsTo(Author::class);
    // }
}
