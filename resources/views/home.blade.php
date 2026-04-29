<x-app-layout>
    <style>
        /* Custom Grid for 4 Columns */
        .book-grid {
            display: grid;
            /* Default: 1 column for mobile */
            grid-template-columns: 1fr;
            gap: 1.5rem;
            width: 100%;
        }

        /* 2 Columns for Tablets (sm/md) */
        @media (min-width: 640px) {
            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* 4 Columns for Desktop (lg) */
        @media (min-width: 1024px) {
            .book-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* Ensures cards fill the height of the row */
        .book-grid > * {
            display: flex;
            height: 100%;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Welcome to PageTurner') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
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
