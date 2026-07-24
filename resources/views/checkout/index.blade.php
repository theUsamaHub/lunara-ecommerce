<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-8">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Billing Address -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h2 class="text-lg font-bold mb-6">Billing Address</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Full Name</label>
                                <input type="text" name="billing_address[name]" value="{{ old('billing_address.name', auth()->user()->name ?? '') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Phone</label>
                                <input type="text" name="billing_address[phone]" value="{{ old('billing_address.phone') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Street Address</label>
                                <input type="text" name="billing_address[street]" value="{{ old('billing_address.street') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">City</label>
                                <input type="text" name="billing_address[city]" value="{{ old('billing_address.city') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">State / Province</label>
                                <input type="text" name="billing_address[state]" value="{{ old('billing_address.state') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">ZIP / Postal Code</label>
                                <input type="text" name="billing_address[zip_code]" value="{{ old('billing_address.zip_code') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Country</label>
                                <input type="text" name="billing_address[country]" value="{{ old('billing_address.country', 'United States') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h2 class="text-lg font-bold mb-6">Shipping Address</h2>
                        <label class="flex items-center gap-2 mb-6">
                            <input type="checkbox" id="same_as_billing" checked
                                   onchange="toggleShipping(this.checked)"
                                   class="rounded border-gray-300 text-black focus:ring-black">
                            <span class="text-sm">Same as billing address</span>
                        </label>

                        <div id="shipping_fields" class="grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
                            <div>
                                <label class="block text-sm font-medium mb-1">Full Name</label>
                                <input type="text" name="shipping_address[name]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Phone</label>
                                <input type="text" name="shipping_address[phone]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Street Address</label>
                                <input type="text" name="shipping_address[street]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">City</label>
                                <input type="text" name="shipping_address[city]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">State / Province</label>
                                <input type="text" name="shipping_address[state]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">ZIP / Postal Code</label>
                                <input type="text" name="shipping_address[zip_code]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Country</label>
                                <input type="text" name="shipping_address[country]"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h2 class="text-lg font-bold mb-6">Payment Method</h2>
                        <div class="space-y-3">
                            @foreach($paymentMethods as $method)
                                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-black transition-colors">
                                    <input type="radio" name="payment_method" value="{{ $method->type }}"
                                           {{ $loop->first ? 'checked' : '' }}
                                           class="text-black focus:ring-black">
                                    <span class="font-medium">{{ $method->name }}</span>
                                    @if($method->description)
                                        <span class="text-sm text-gray-500">- {{ $method->description }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Order Notes -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h2 class="text-lg font-bold mb-4">Order Notes (Optional)</h2>
                        <textarea name="notes" rows="3" placeholder="Any special instructions..."
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black"></textarea>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 rounded-2xl p-6 sticky top-24">
                        <h2 class="text-lg font-bold mb-6">Order Summary</h2>

                        <div class="space-y-4 mb-6">
                            @foreach($cart->items as $item)
                                <div class="flex gap-3">
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg overflow-hidden shrink-0">
                                        @if($item->product->images->count())
                                            <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}"
                                                 alt="" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium line-clamp-1">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                                        <p class="text-sm font-medium">${{ number_format($item->getTotal(), 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Coupon -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Coupon Code</label>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" id="coupon_code" placeholder="Enter coupon"
                                       class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
                                <button type="button" onclick="applyCoupon()" class="bg-gray-100 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Apply</button>
                            </div>
                            <p id="coupon-message" class="text-sm mt-1 hidden"></p>
                        </div>

                        <!-- Gift Card -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Gift Card</label>
                            <div class="flex gap-2">
                                <input type="text" name="gift_card_code" id="gift_card_code" placeholder="Enter gift card"
                                       class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
                                <button type="button" onclick="applyGiftCard()" class="bg-gray-100 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Apply</button>
                            </div>
                            <p id="giftcard-message" class="text-sm mt-1 hidden"></p>
                        </div>

                        <div class="space-y-3 border-t border-gray-200 pt-4 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span>${{ number_format($cart->getSubtotal(), 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Tax (10%)</span>
                                <span>${{ number_format($cart->getTaxAmount(), 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Shipping</span>
                                <span>$0.00</span>
                            </div>
                            <div id="discount-row" class="flex justify-between text-sm text-green-600 hidden">
                                <span>Discount</span>
                                <span id="discount-amount">-$0.00</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mb-6">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span>${{ number_format($cart->getTotal(), 2) }}</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full bg-black text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                            Place Order
                        </button>

                        <p class="text-xs text-gray-500 text-center mt-4">
                            By placing your order, you agree to our Terms of Service and Privacy Policy.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleShipping(sameAsBilling) {
            const fields = document.getElementById('shipping_fields');
            if (sameAsBilling) {
                fields.classList.add('hidden');
            } else {
                fields.classList.remove('hidden');
            }
        }

        async function applyCoupon() {
            const code = document.getElementById('coupon_code').value;
            const messageEl = document.getElementById('coupon-message');
            const discountRow = document.getElementById('discount-row');
            const discountAmount = document.getElementById('discount-amount');

            if (!code) return;

            try {
                const response = await fetch('{{ route("checkout.apply-coupon") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ code }),
                });

                const result = await response.json();

                messageEl.classList.remove('hidden');
                if (result.valid) {
                    messageEl.textContent = result.message;
                    messageEl.classList.add('text-green-600');
                    messageEl.classList.remove('text-red-600');
                    discountRow.classList.remove('hidden');
                    discountAmount.textContent = '-$' + result.discount.toFixed(2);
                } else {
                    messageEl.textContent = result.message;
                    messageEl.classList.add('text-red-600');
                    messageEl.classList.remove('text-green-600');
                    discountRow.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error applying coupon:', error);
            }
        }

        async function applyGiftCard() {
            const code = document.getElementById('gift_card_code').value;
            const messageEl = document.getElementById('giftcard-message');
            const discountRow = document.getElementById('discount-row');
            const discountAmount = document.getElementById('discount-amount');

            if (!code) return;

            try {
                const response = await fetch('{{ route("checkout.apply-giftcard") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ code }),
                });

                const result = await response.json();

                messageEl.classList.remove('hidden');
                if (result.valid) {
                    messageEl.textContent = result.message;
                    messageEl.classList.add('text-green-600');
                    messageEl.classList.remove('text-red-600');
                    discountRow.classList.remove('hidden');
                    discountAmount.textContent = '-$' + result.discount.toFixed(2);
                } else {
                    messageEl.textContent = result.message;
                    messageEl.classList.add('text-red-600');
                    messageEl.classList.remove('text-green-600');
                    discountRow.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error applying gift card:', error);
            }
        }
    </script>
</x-app-layout>
