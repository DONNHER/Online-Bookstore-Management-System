@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
            <h1 class="text-2xl font-semibold">{{ $book->title }}</h1>
            <div class="text-sm text-gray-600">By {{ $book->author }}</div>
            <div class="mt-4">{!! nl2br(e($book->description)) !!}</div>

            <div class="mt-6">
                <h2 class="text-lg font-medium">Reviews</h2>

                @if(session('success'))
                    <div class="mt-2 text-green-700">{{ session('success') }}</div>
                @endif

                @auth
                    <form action="{{ route('books.reviews.store', $book) }}" method="POST" class="mt-4 border p-4 rounded bg-white">
                        @csrf
                        <div class="grid gap-3">
                            <div>
                                <label class="block text-sm font-medium">Rating</label>
                                <select name="rating" required class="mt-1">
                                    @for($i=1;$i<=5;$i++)
                                        <option value="{{ $i }}">{{ $i }} star{{ $i>1 ? 's' : '' }}</option>
                                    @endfor
                                </select>
                                @error('rating') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium">Comment</label>
                                <textarea name="comment" class="mt-1 block w-full"></textarea>
                                @error('comment') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <button class="px-4 py-2 bg-blue-600 text-white rounded">Submit Review</button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="mt-4"><a href="{{ route('login') }}" class="text-blue-600">Log in</a> to leave a review.</div>
                @endauth

                <div class="mt-3 space-y-3">
                    @foreach($book->reviews as $review)
                        <div class="border p-3 rounded bg-white">
                            <div class="flex items-center justify-between">
                                <div class="font-semibold">{{ $review->user?->name ?? 'User' }}</div>
                                <x-review-stars :rating="$review->rating" />
                            </div>
                            <div class="mt-2 text-sm text-gray-700">{{ $review->comment }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <aside>
            <div class="sticky top-20">
                <x-book-card :book="$book" />
                <div class="mt-4">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <button class="w-full px-4 py-2 bg-green-600 text-white rounded">Buy Now</button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
