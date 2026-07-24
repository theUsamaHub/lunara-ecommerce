@props(['product'])

<a href="{{ route('products.show', $product) }}" class="group">
    <div class="bg-gray-100 rounded-2xl aspect-square overflow-hidden mb-4 relative">
        @if($product->images->count())
            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        @if($product->discount_price)
            <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">
                -{{ $product->getDiscountPercentage() }}%
            </span>
        @endif

        @if($product->is_new_arrival)
            <span class="absolute top-3 right-3 bg-black text-white text-xs font-medium px-2 py-1 rounded-full">
                New
            </span>
        @endif

        @auth
        <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="absolute top-3 right-3" style="{{ $product->is_new_arrival ? 'top: 2.5rem;' : '' }}">
            @csrf
            <button type="submit" class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-gray-100 transition-colors">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
        </form>
        @endauth
    </div>

    <div>
        @if($product->brand)
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">{{ $product->brand->name }}</p>
        @endif
        <h3 class="font-medium text-sm mb-2 line-clamp-2 group-hover:text-gray-600 transition-colors">{{ $product->name }}</h3>
        <div class="flex items-center gap-2">
            @if($product->discount_price)
                <span class="font-semibold">${{ number_format($product->discount_price, 2) }}</span>
                <span class="text-sm text-gray-400 line-through">${{ number_format($product->price, 2) }}</span>
            @else
                <span class="font-semibold">${{ number_format($product->price, 2) }}</span>
            @endif
        </div>
    </div>
</a>
