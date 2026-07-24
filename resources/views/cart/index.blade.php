<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

        @if($cart && $cart->items->count())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="space-y-6">
                        @foreach($cart->items as $item)
                            <div class="flex gap-4 bg-white border border-gray-200 rounded-2xl p-4">
                                <div class="w-24 h-24 bg-gray-100 rounded-lg overflow-hidden shrink-0">
                                    @if($item->product->images->count())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}"
                                             alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-medium">{{ $item->product->name }}</h3>
                                    @if($item->variant)
                                        <p class="text-sm text-gray-500">{{ $item->variant->name }}</p>
                                    @endif
                                    <p class="text-sm text-gray-500 mt-1">${{ number_format($item->price, 2) }}</p>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center border border-gray-300 rounded-lg">
                                            <form action="{{ route('cart.update', $item) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ max(0, $item->quantity - 1) }}">
                                                <button type="submit" class="px-3 py-1 hover:bg-gray-100">-</button>
                                            </form>
                                            <span class="px-4 py-1">{{ $item->quantity }}</span>
                                            <form action="{{ route('cart.update', $item) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                                <button type="submit" class="px-3 py-1 hover:bg-gray-100">+</button>
                                            </form>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <span class="font-semibold">${{ number_format($item->getTotal(), 2) }}</span>
                                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-600 text-sm">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 rounded-2xl p-6 sticky top-24">
                        <h2 class="text-lg font-bold mb-4">Order Summary</h2>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal ({{ $cart->getItemCount() }} items)</span>
                                <span>${{ number_format($cart->getSubtotal(), 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Tax (10%)</span>
                                <span>${{ number_format($cart->getTaxAmount(), 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Shipping</span>
                                <span>Calculated at checkout</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mb-6">
                            <div class="flex justify-between font-bold">
                                <span>Total</span>
                                <span>${{ number_format($cart->getTotal(), 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="block w-full bg-black text-white text-center py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                            Proceed to Checkout
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="block text-center text-sm text-gray-600 hover:text-black mt-4">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <h2 class="text-2xl font-bold mb-4">Your cart is empty</h2>
                <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-black text-white px-8 py-3 rounded-full font-medium hover:bg-gray-800 transition-colors">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
