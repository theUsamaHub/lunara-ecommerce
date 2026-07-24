<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-8">My Wishlist</h1>

        @if($wishlists->count())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($wishlists as $wishlist)
                    @include('components.product-card', ['product' => $wishlist->product])
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <h2 class="text-2xl font-bold mb-4">Your wishlist is empty</h2>
                <p class="text-gray-600 mb-8">Save items you love to your wishlist and come back to them anytime.</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-black text-white px-8 py-3 rounded-full font-medium hover:bg-gray-800 transition-colors">
                    Discover Products
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
