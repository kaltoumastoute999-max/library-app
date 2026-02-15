<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Laravel Basics',
            'category' => 'Programming',
            'price' => 120,
            'image' => null
        ]);

        Book::create([
            'title' => 'Clean Code',
            'category' => 'Programming',
            'price' => 150,
            'image' => null
        ]);

        Book::create([
            'title' => 'The Alchemist',
            'category' => 'Novel',
            'price' => 80,
            'image' => null
        ]);
    }
}
