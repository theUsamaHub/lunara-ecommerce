<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-8">Payment</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Form -->
            <div class="lg:col-span-2">
                <div class="bg-white border border-gray-200 rounded-2xl p-6">
                    <h2 class="text-lg font-bold mb-6">Card Payment</h2>

                    <div id="payment-element" class="mb-6">
                        <!-- Stripe Payment Element will be mounted here -->
                    </div>

                    <div id="payment-errors" class="text-red-600 text-sm mb-4 hidden"></div>

                    <button id="submit-payment" type="button"
                            class="w-full bg-black text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Pay ${{ number_format($order->total, 2) }}
                    </button>
                </div>

                <!-- Other Payment Methods -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6 mt-6">
                    <h2 class="text-lg font-bold mb-4">Other Payment Methods</h2>
                    <div class="space-y-3">
                        <a href="{{ route('checkout.store') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-black transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🏦</span>
                                <div>
                                    <p class="font-medium">PayPal</p>
                                    <p class="text-sm text-gray-500">Pay securely with PayPal</p>
                                </div>
                            </div>
                        </a>
                        <a href="{{ route('checkout.store') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-black transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">💵</span>
                                <div>
                                    <p class="font-medium">Cash on Delivery</p>
                                    <p class="text-sm text-gray-500">Pay when you receive your order</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-2xl p-6 sticky top-24">
                    <h2 class="text-lg font-bold mb-4">Order Summary</h2>

                    <div class="space-y-4 mb-6">
                        @foreach($order->items as $item)
                            <div class="flex gap-3">
                                <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden shrink-0">
                                    @if($item->product && $item->product->images->count())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium line-clamp-1">{{ $item->name }}</p>
                                    <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                                </div>
                                <span class="text-sm font-medium">${{ number_format($item->total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 border-t border-gray-200 pt-4 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span>${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span>${{ number_format($order->tax_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span>${{ number_format($order->shipping_amount, 2) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Discount</span>
                                <span>-${{ number_format($order->discount_amount, 2) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('{{ config("services.stripe.key") }}');
        const elements = stripe.elements({
            clientSecret: '{{ $clientSecret }}',
            appearance: {
                theme: 'stripe',
                variables: {
                    colorPrimary: '#000000',
                    borderRadius: '8px',
                }
            }
        });

        const paymentElement = elements.create('payment');
        paymentElement.mount('#payment-element');

        const submitButton = document.getElementById('submit-payment');
        const errorDiv = document.getElementById('payment-errors');

        submitButton.addEventListener('click', async () => {
            submitButton.disabled = true;
            submitButton.textContent = 'Processing...';

            const { error } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    return_url: '{{ route("payment.stripe.success") }}',
                },
            });

            if (error) {
                errorDiv.textContent = error.message;
                errorDiv.classList.remove('hidden');
                submitButton.disabled = false;
                submitButton.textContent = 'Pay ${{ number_format($order->total, 2) }}';
            }
        });
    </script>
</x-app-layout>
