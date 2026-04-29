@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-xl font-semibold mb-4">Edit Book</h1>

    <form action="{{ route('admin.books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium">Title</label>
                <input name="title" value="{{ old('title', $book->title) }}" class="mt-1 block w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Author</label>
                <input name="author" value="{{ old('author', $book->author) }}" class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium">Category</label>
                <select name="category_id" class="mt-1 block w-full" required>
                    <option value="">-- Select --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @if(old('category_id', $book->category_id)==$c->id) selected @endif>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Price</label>
                <input name="price" value="{{ old('price', $book->price) }}" class="mt-1 block w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Stock</label>
                <input name="stock" value="{{ old('stock', $book->stock) }}" class="mt-1 block w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium">ISBN</label>
                <input name="isbn" value="{{ old('isbn', $book->isbn) }}" class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" class="mt-1 block w-full">{{ old('description', $book->description) }}</textarea>
            </div>

            <div class="pt-4">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                <a href="{{ route('admin.books.index') }}" class="ml-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
