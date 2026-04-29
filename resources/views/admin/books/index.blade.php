@extends('layouts.app')

@section('content')
<div class="w-full px-6 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Books</h1>
        <a href="{{ route('admin.books.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Create Book</a>
    </div>

    @if(session('success'))
        <div class="mb-4 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-4 gap-4">
        @foreach($books as $book)
            <div class="bg-white rounded-lg shadow p-4 flex flex-col h-full">
                <img src="{{ $book->cover_image ?? 'https://via.placeholder.com/300x400?text=No+Cover' }}" alt="{{ $book->title }}" class="w-full h-40 object-cover rounded">
                <h3 class="font-semibold mt-3">{{ Str::limit($book->title,40) }}</h3>
                <div class="text-sm text-gray-500">{{ $book->category?->name ?? 'Uncategorized' }}</div>
                <div class="mt-2 font-bold">₱{{ number_format($book->price,2) }}</div>

                <div class="mt-3 mt-auto flex items-center gap-2">
                    <a href="{{ route('admin.books.edit', $book) }}" class="inline-block px-3 py-1 bg-indigo-600 text-white rounded">Edit</a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('Delete this book?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $books->links() }}</div>
</div>
@endsection
