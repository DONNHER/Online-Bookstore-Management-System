<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /** Store a simple 'Buy Now' order for a single book. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $quantity = $data['quantity'] ?? 1;

        $book = Book::findOrFail($data['book_id']);

        if (($book->stock ?? $book->quantity ?? 0) < $quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        $total = $book->price * $quantity;

        $order = Order::create([
            'user_id' => $user->id,
            'total' => $total,
            'status' => 'pending',
            'shipping_address' => null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $book->id,
            'quantity' => $quantity,
            'unit_price' => $book->price,
        ]);

        // decrement stock where applicable
        if (isset($book->stock)) {
            $book->decrement('stock', $quantity);
        } elseif (isset($book->quantity)) {
            $book->decrement('quantity', $quantity);
        }

        return redirect()->route('dashboard')->with('success', 'Order placed successfully.');
    }

    /** Show the authenticated customer's order list. */
    public function index()
    {
        $user = Auth::user();
        $orders = Order::with('items.book')->where('user_id', $user->id)->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /** Show a single order if it belongs to the authenticated user (or admin). */
    public function show($id)
    {
        $user = Auth::user();
        $order = Order::with('items.book', 'user')->findOrFail($id);

        if ($order->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }

    /** Cancel an order for the authenticated user (only when pending). */
    public function cancel($id)
    {
        $user = Auth::user();
        $order = Order::findOrFail($id);

        if ($order->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('orders.show', $order)->with('success', 'Order cancelled.');
    }
}
