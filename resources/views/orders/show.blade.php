<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold">Order {{ $order->order_number }}</h1>
                <p class="text-gray-500 mt-1">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-medium
                {{ match($order->status) {
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'processing' => 'bg-blue-100 text-blue-800',
                    'shipped' => 'bg-purple-100 text-purple-800',
                    'delivered' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                    default => 'bg-gray-100 text-gray-800',
                } }}">
                {{ $order->getStatusLabel() }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Order Items -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6">
                    <h2 class="text-lg font-bold mb-6">Order Items</h2>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex gap-4">
                                <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden shrink-0">
                                    @if($item->product && $item->product->images->count())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}"
                                             alt="" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-medium">{{ $item->name }}</h3>
                                    <p class="text-sm text-gray-500">SKU: {{ $item->sku }}</p>
                                    <div class="flex justify-between mt-2">
                                        <span class="text-sm">Qty: {{ $item->quantity }}</span>
                                        <span class="font-medium">${{ number_format($item->total, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6">
                    <h2 class="text-lg font-bold mb-6">Order Timeline</h2>
                    <div class="space-y-4">
                        @foreach($order->statusHistory->sortByDesc('created_at') as $history)
                            <div class="flex gap-4">
                                <div class="w-3 h-3 bg-black rounded-full mt-1.5 shrink-0"></div>
                                <div>
                                    <p class="font-medium">{{ $history->status }}</p>
                                    @if($history->notes)
                                        <p class="text-sm text-gray-500">{{ $history->notes }}</p>
                                    @endif
                                    <p class="text-xs text-gray-400 mt-1">{{ $history->created_at->format('M d, Y g:i A') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Summary -->
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h2 class="text-lg font-bold mb-4">Order Summary</h2>
                    <div class="space-y-3">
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
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between font-bold">
                                <span>Total</span>
                                <span>${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Addresses -->
                @if($order->billing_address)
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h3 class="font-medium mb-3">Billing Address</h3>
                        <div class="text-sm text-gray-600">
                            <p>{{ $order->billing_address['name'] }}</p>
                            <p>{{ $order->billing_address['street'] }}</p>
                            <p>{{ $order->billing_address['city'] }}, {{ $order->billing_address['state'] }} {{ $order->billing_address['zip_code'] }}</p>
                            <p>{{ $order->billing_address['country'] }}</p>
                        </div>
                    </div>
                @endif

                @if($order->shipping_address)
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h3 class="font-medium mb-3">Shipping Address</h3>
                        <div class="text-sm text-gray-600">
                            <p>{{ $order->shipping_address['name'] }}</p>
                            <p>{{ $order->shipping_address['street'] }}</p>
                            <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip_code'] }}</p>
                            <p>{{ $order->shipping_address['country'] }}</p>
                        </div>
                    </div>
                @endif

                <!-- Payment Info -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6">
                    <h3 class="font-medium mb-3">Payment Information</h3>
                    <div class="text-sm text-gray-600">
                        <p>Method: {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                        <p>Status: <span class="font-medium">{{ ucfirst($order->payment_status) }}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
