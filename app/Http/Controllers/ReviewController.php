<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /** Store a new review for a book. */
    public function store(Request $request, Book $book)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Requirement: "Write reviews (only for books they have purchased)"
        $hasPurchased = Order::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'shipped'])
            ->whereHas('items', function ($query) use ($book) {
                $query->where('book_id', $book->id);
            })->exists();

        if (!$hasPurchased) {
            return redirect()->back()->with('error', 'You can only review books you have purchased and paid for.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        Review::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $book->id],
            [
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        return redirect()->route('books.show', $book)->with('success', 'Review submitted successfully.');
    }
}
