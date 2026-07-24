<x-app-layout>
    <!-- Hero Section -->
    <section class="relative bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="max-w-2xl">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">Premium Lifestyle Collection</h1>
                <p class="text-gray-400 text-lg mb-8">Curated essentials for the modern individual. Discover timeless pieces crafted with precision and elegance.</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-white text-black px-8 py-3 rounded-full font-medium hover:bg-gray-200 transition-colors">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    @if($featuredCategories->count())
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8">Shop by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($featuredCategories as $category)
                <a href="{{ route('categories.show', $category) }}" class="group">
                    <div class="bg-gray-100 rounded-2xl aspect-square flex items-center justify-center overflow-hidden mb-4">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <span class="text-4xl text-gray-400">{{ $category->icon ?? '📦' }}</span>
                        @endif
                    </div>
                    <h3 class="font-medium text-center">{{ $category->name }}</h3>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Featured Products -->
    @if($featuredProducts->count())
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">Featured Products</h2>
                <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-black transition-colors">View All →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Trending Products -->
    @if($trendingProducts->count())
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">Trending Now</h2>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="text-sm text-gray-600 hover:text-black transition-colors">View All →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($trendingProducts as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- New Arrivals -->
    @if($newArrivals->count())
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">New Arrivals</h2>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="text-sm text-gray-600 hover:text-black transition-colors">View All →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($newArrivals as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Best Sellers -->
    @if($bestSellers->count())
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">Best Sellers</h2>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="text-sm text-gray-600 hover:text-black transition-colors">View All →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($bestSellers as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Featured Brands -->
    @if($featuredBrands->count())
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8 text-center">Featured Brands</h2>
            <div class="grid grid-cols-3 md:grid-cols-6 gap-8 items-center">
                @foreach($featuredBrands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="flex items-center justify-center p-4 bg-white rounded-xl hover:shadow-md transition-shadow">
                    @if($brand->logo)
                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="h-12 object-contain grayscale hover:grayscale-0 transition-all">
                    @else
                        <span class="text-lg font-semibold text-gray-400">{{ $brand->name }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Customer Reviews -->
    @if($reviews->count())
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8 text-center">What Our Customers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($reviews as $review)
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="flex items-center mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm mb-4">"{{ $review->body }}"</p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-gray-600">{{ substr($review->user->name, 0, 1) }}</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">{{ $review->user->name }}</p>
                            <p class="text-xs text-gray-500">Verified Buyer</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Stats -->
    <section class="py-16 bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold mb-2">10K+</div>
                    <div class="text-gray-400 text-sm">Happy Customers</div>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">500+</div>
                    <div class="text-gray-400 text-sm">Premium Products</div>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">50+</div>
                    <div class="text-gray-400 text-sm">Luxury Brands</div>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">24/7</div>
                    <div class="text-gray-400 text-sm">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold mb-4">Join Our Newsletter</h2>
            <p class="text-gray-600 mb-8">Subscribe to get special offers, free giveaways, and exclusive deals.</p>
            <form class="max-w-md mx-auto flex">
                <input type="email" placeholder="Enter your email" class="flex-1 border border-gray-300 rounded-l-full px-6 py-3 focus:outline-none focus:border-black">
                <button type="submit" class="bg-black text-white px-8 py-3 rounded-r-full font-medium hover:bg-gray-800 transition-colors">Subscribe</button>
            </form>
        </div>
    </section>
</x-app-layout>
