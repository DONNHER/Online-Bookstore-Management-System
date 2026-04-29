<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_book()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.books.store'), [
                'title' => 'Test Book',
                'author' => 'Author Name',
                'description' => 'A test book',
                'price' => 199.99,
                'stock' => 10,
                'category_id' => $category->id,
                'isbn' => 'ISBN-TEST-1234',
            ])
            ->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas('books', ['title' => 'Test Book', 'isbn' => 'ISBN-TEST-1234']);
    }
}
