<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\BookSeeder; // ✅ ضروري

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ❌ حبسي user factory دابا
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // ✅ هذا هو المهم
        $this->call(BookSeeder::class);
    }
}
