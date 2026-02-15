use Illuminate\Support\Facades\DB;

public function run(): void
{
    DB::table('books')->insert([
        [
            'title' => 'Book Title 1',
            'category' => 'Fiction',
            'price' => 19.99,
            'image' => 'assets/img/hero-bg.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Book Title 2',
            'category' => 'Science',
            'price' => 24.99,
            'image' => 'assets/img/hero-bg.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        // ajoute d'autres livres si nécessaire
    ]);
}
