@props(['book'])

<div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-200 flex flex-col h-full">

    {{-- Cover Image --}}
    <div class="w-full h-48 bg-gray-50 rounded overflow-hidden mb-3 border border-gray-200">
        @if($book->cover_image)
            <img src="{{ $book->cover_image }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                No Image
            </div>
        @endif
    </div>

    {{-- Title --}}
    <h3 class="font-semibold text-gray-900 text-sm leading-tight">
        <a href="{{ route('books.show', $book) }}" class="hover:text-indigo-600">
            {{ $book->title }}
        </a>
    </h3>

    {{-- Author --}}
    <p class="text-xs text-gray-500 mb-2">
        by {{ $book->author ?? 'Unknown Author' }}
    </p>

    {{-- Price + Category --}}
    <div class="flex items-center justify-between mb-3">
        <span class="text-indigo-600 font-bold">
            ₱{{ number_format($book->price, 2) }}
        </span>

        @if($book->category)
            <span class="text-[10px] px-2 py-0.5 bg-indigo-50 text-indigo-500 rounded">
                {{ $book->category->name }}
            </span>
        @endif
    </div>

    {{-- Buy Button --}}
    <div class="mt-auto">
        @auth
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <input type="hidden" name="quantity" value="1">

                <button type="submit"
                    class="w-full bg-indigo-600 text-white text-xs py-2 rounded hover:bg-indigo-700">
                    Buy Now
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
               class="w-full block text-center bg-gray-800 text-white text-xs py-2 rounded hover:bg-gray-700">
               Login to Buy
            </a>
        @endauth
    </div>

</div>
