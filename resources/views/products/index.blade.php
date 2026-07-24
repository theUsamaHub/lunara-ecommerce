<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold">All Products</h1>
            <p class="text-gray-600 mt-2">{{ $products->total() }} products found</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filters Sidebar -->
            <aside class="lg:w-64 shrink-0">
                <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Search</label>
                        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                               placeholder="Search products..."
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Category</label>
                        <select name="category" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
                            <option value="">All Categories</option>
                            @foreach(\App\Models\Category::active()->whereNull('parent_id')->get() as $cat)
                                <option value="{{ $cat->slug }}" {{ ($filters['category'] ?? '') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Price Range</label>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}"
                                   placeholder="Min" class="w-1/2 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                            <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}"
                                   placeholder="Max" class="w-1/2 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                        </div>
                    </div>

                    <!-- Rating -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Minimum Rating</label>
                        <select name="rating" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
                            <option value="">Any Rating</option>
                            <option value="4" {{ ($filters['rating'] ?? '') === '4' ? 'selected' : '' }}>4+ Stars</option>
                            <option value="3" {{ ($filters['rating'] ?? '') === '3' ? 'selected' : '' }}>3+ Stars</option>
                            <option value="2" {{ ($filters['rating'] ?? '') === '2' ? 'selected' : '' }}>2+ Stars</option>
                        </select>
                    </div>

                    <!-- In Stock -->
                    <div>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="in_stock" value="1" {{ ($filters['in_stock'] ?? '') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-black focus:ring-black">
                            <span class="text-sm">In Stock Only</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-black text-white py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">Apply Filters</button>
                    <a href="{{ route('products.index') }}" class="block text-center text-sm text-gray-600 hover:text-black">Clear All</a>
                </form>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Sort -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">Sort by:</label>
                        <select onchange="window.location.href=this.value" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                            <option value="{{ route('products.index', array_merge($filters, ['sort' => 'newest'])) }}" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="{{ route('products.index', array_merge($filters, ['sort' => 'price_low'])) }}" {{ ($filters['sort'] ?? '') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="{{ route('products.index', array_merge($filters, ['sort' => 'price_high'])) }}" {{ ($filters['sort'] ?? '') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="{{ route('products.index', array_merge($filters, ['sort' => 'popular'])) }}" {{ ($filters['sort'] ?? '') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="{{ route('products.index', array_merge($filters, ['sort' => 'rating'])) }}" {{ ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                        </select>
                    </div>
                </div>

                <!-- Grid -->
                @if($products->count())
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
                        <p class="text-gray-500">Try adjusting your filters or search terms.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
