<x-app-layout>
    <style>
        /* Custom Grid for 4 Columns */
        .book-grid {
            display: grid;
            gap: 1.5rem;
            width: 100%;
            /* Mobile: 1 column */
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        /* Tablets: 2 columns */
        @media (min-width: 640px) {
            .book-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Desktop: 4 columns */
        @media (min-width: 1024px) {
            .book-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        /* Ensures the card component itself doesn't break the grid */
        .book-grid > * {
            min-width: 0; 
            display: block;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Welcome back, ') . Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Featured Books</h3>
                <p class="mb-6 text-gray-600">Browse featured books — click a book for details.</p>

                <div class="book-grid">
                    @forelse($books as $book)
                        <x-book-card :book="$book" />
                    @empty
                        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #6b7280;">
                            No books found in the library.
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>