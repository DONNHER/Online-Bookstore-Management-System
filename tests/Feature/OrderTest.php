<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_place_buy_now_order()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $book = Book::factory()->create(['stock' => 5]);

        $this->actingAs($customer)
            ->post(route('orders.store'), ['book_id' => $book->id])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('orders', ['user_id' => $customer->id]);
        $this->assertDatabaseHas('order_items', ['book_id' => $book->id]);

        $book->refresh();
        $this->assertEquals(4, $book->stock);
    }
}
