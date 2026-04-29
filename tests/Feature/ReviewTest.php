<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_submit_review()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $book = Book::factory()->create();

        $this->actingAs($user)
            ->post(route('books.reviews.store', $book), ['rating' => 5, 'comment' => 'Great book'])
            ->assertRedirect(route('books.show', $book));

        $this->assertDatabaseHas('reviews', ['book_id' => $book->id, 'user_id' => $user->id, 'rating' => 5]);
    }
}
