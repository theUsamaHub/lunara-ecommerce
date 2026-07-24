<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-12">
            <form action="{{ route('search') }}" method="GET" class="relative">
                <input type="text" name="q" value="{{ $query }}" placeholder="Search products..."
                       class="w-full border border-gray-300 rounded-full px-6 py-4 pr-14 focus:outline-none focus:border-black text-lg">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>
        </div>

        @if($query)
            <div class="mb-8">
                <h1 class="text-3xl font-bold">Search Results for "{{ $query }}"</h1>
                <p class="text-gray-600 mt-2">{{ $products->total() }} products found</p>
            </div>
        @endif

        @if($products->count())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-12">
                {{ $products->withQueryString()->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h2 class="text-2xl font-bold mb-4">No results found</h2>
                <p class="text-gray-600">Try searching with different keywords.</p>
            </div>
        @endif
    </div>
</x-app-layout>
