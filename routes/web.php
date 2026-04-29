<?php

use App\Http\Controllers\ProfileController;
use App\Models\Book;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    $books = Book::latest()->paginate(25);
    return view('home', compact('books'));
})->name('home');

Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');


// --- CUSTOMER ROUTES (Logged In) ---
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard: a personalized area for authenticated users
    Route::get('/dashboard', function () {
        $books = Book::latest()->paginate(20);
        return view('dashboard', compact('books'));
    })->name('dashboard');

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        // These are standard Breeze profile routes
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Orders & Shopping
    Route::controller(OrderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders.index');
        Route::get('/orders/{order}', 'show')->name('orders.show');
        Route::post('/orders', 'store')->name('orders.store'); // Buy Now
        Route::post('/orders/{order}/cancel', 'cancel')->name('orders.cancel');
    });

    // Reviews
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('books.reviews.store');
});


// --- ADMIN ROUTES ---
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('books', BookController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'update'])->name('orders.update');
    });

require __DIR__.'/auth.php';
