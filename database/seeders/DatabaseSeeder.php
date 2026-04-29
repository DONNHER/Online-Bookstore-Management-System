<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin and customer accounts
        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $customer = User::updateOrCreate([
            'email' => 'customer@example.com',
        ], [
            'name' => 'Customer User',
            'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        // Create categories
        $categories = Category::factory()->count(5)->create();

        // Create 15 books distributed across categories
        $books = Book::factory()->count(15)->make()->each(function ($book) use ($categories) {
            $category = $categories->random();
            $book->category_id = $category->id;
            $book->save();
        });

        // Add some reviews from the customer for a few books
        $books->random(8)->each(function ($book) use ($customer) {
            Review::factory()->create([
                'user_id' => $customer->id,
                'book_id' => $book->id,
            ]);
        });
    }
}
