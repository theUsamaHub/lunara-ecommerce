<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-black">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-black">Products</a>
            <span>/</span>
            <span class="text-gray-900">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div>
                <div class="bg-gray-100 rounded-2xl aspect-square overflow-hidden mb-4">
                    @if($product->images->count())
                        <img id="mainImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                             alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->images as $image)
                            <button onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'"
                                    class="bg-gray-100 rounded-lg aspect-square overflow-hidden hover:ring-2 hover:ring-black transition-all">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                @if($product->brand)
                    <p class="text-sm text-gray-500 uppercase tracking-wider mb-2">{{ $product->brand->name }}</p>
                @endif

                <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>

                <!-- Rating -->
                @if($product->reviews->count())
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= round($product->reviews->avg('rating')) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-600">({{ $product->reviews->count() }} reviews)</span>
                    </div>
                @endif

                <!-- Price -->
                <div class="flex items-center gap-3 mb-6">
                    @if($product->discount_price)
                        <span class="text-3xl font-bold">${{ number_format($product->discount_price, 2) }}</span>
                        <span class="text-xl text-gray-400 line-through">${{ number_format($product->price, 2) }}</span>
                        <span class="bg-red-100 text-red-600 text-sm font-medium px-3 py-1 rounded-full">
                            Save {{ $product->getDiscountPercentage() }}%
                        </span>
                    @else
                        <span class="text-3xl font-bold">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                <!-- Short Description -->
                @if($product->short_description)
                    <p class="text-gray-600 mb-6">{{ $product->short_description }}</p>
                @endif

                <!-- Stock Status -->
                <div class="mb-6">
                    @if($product->isInStock())
                        <span class="text-green-600 text-sm font-medium">✓ In Stock ({{ $product->stock }} available)</span>
                    @else
                        <span class="text-red-600 text-sm font-medium">Out of Stock</span>
                    @endif
                </div>

                <!-- Add to Cart -->
                @if($product->isInStock())
                    <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-4 mb-8">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button type="button" onclick="updateQuantity(-1)" class="px-4 py-3 hover:bg-gray-100 transition-colors">-</button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="w-16 text-center border-0 focus:outline-none">
                            <button type="button" onclick="updateQuantity(1)" class="px-4 py-3 hover:bg-gray-100 transition-colors">+</button>
                        </div>
                        <button type="submit" class="flex-1 bg-black text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-lg font-medium cursor-not-allowed mb-8">
                        Out of Stock
                    </button>
                @endif

                <!-- Specifications -->
                @if($product->specifications)
                    <div class="border-t border-gray-200 pt-6 mb-6">
                        <h3 class="font-medium mb-4">Specifications</h3>
                        <dl class="grid grid-cols-2 gap-4">
                            @foreach($product->specifications as $key => $value)
                                <div>
                                    <dt class="text-sm text-gray-500">{{ $key }}</dt>
                                    <dd class="text-sm font-medium">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                <!-- Categories -->
                @if($product->categories->count())
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-medium mb-2">Categories</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->categories as $category)
                                <a href="{{ route('categories.show', $category) }}"
                                   class="text-sm text-gray-600 hover:text-black bg-gray-100 px-3 py-1 rounded-full">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Description -->
        @if($product->description)
            <div class="mt-16">
                <h2 class="text-2xl font-bold mb-6">Description</h2>
                <div class="prose prose-lg max-w-none">
                    {!! $product->description !!}
                </div>
            </div>
        @endif

        <!-- Reviews -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold mb-6">Customer Reviews</h2>

            @auth
                <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                    <h3 class="font-medium mb-4">Write a Review</h3>
                    <form action="{{ route('reviews.store', $product) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">Rating</label>
                            <div class="flex gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" onclick="setRating({{ $i }})" class="text-gray-300 hover:text-yellow-400 star-btn">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </button>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating" value="5">
                        </div>
                        <div class="mb-4">
                            <input type="text" name="title" placeholder="Review title (optional)" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        </div>
                        <div class="mb-4">
                            <textarea name="body" rows="4" placeholder="Share your experience..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black"></textarea>
                        </div>
                        <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">Submit Review</button>
                    </form>
                </div>
            @else
                <p class="text-gray-600 mb-8"><a href="{{ route('login') }}" class="text-black underline">Login</a> to write a review.</p>
            @endauth

            @if($product->reviews->count())
                <div class="space-y-6">
                    @foreach($product->reviews as $review)
                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                @if($review->is_verified_purchase)
                                    <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Verified Purchase</span>
                                @endif
                            </div>
                            @if($review->title)
                                <h4 class="font-medium mb-1">{{ $review->title }}</h4>
                            @endif
                            <p class="text-gray-600 text-sm mb-2">{{ $review->body }}</p>
                            <p class="text-xs text-gray-500">By {{ $review->user->name }} · {{ $review->created_at->diffForHumans() }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No reviews yet. Be the first to review this product!</p>
            @endif
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count())
            <div class="mt-16">
                <h2 class="text-2xl font-bold mb-8">You May Also Like</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        function updateQuantity(change) {
            const input = document.getElementById('quantity');
            const newVal = parseInt(input.value) + change;
            if (newVal >= 1 && newVal <= parseInt(input.max)) {
                input.value = newVal;
            }
        }

        function setRating(rating) {
            document.getElementById('rating').value = rating;
            document.querySelectorAll('.star-btn').forEach((btn, index) => {
                btn.classList.toggle('text-yellow-400', index < rating);
                btn.classList.toggle('text-gray-300', index >= rating);
            });
        }
    </script>
</x-app-layout>
