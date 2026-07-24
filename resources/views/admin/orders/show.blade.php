@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold">Order {{ $order->order_number }}</h2>
        <p class="text-gray-500 text-sm">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Items -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Order Items</h3>
            <table class="w-full">
                <thead>
                    <tr class="text-left text-sm text-gray-500 border-b">
                        <th class="pb-3 font-medium">Product</th>
                        <th class="pb-3 font-medium">SKU</th>
                        <th class="pb-3 font-medium">Qty</th>
                        <th class="pb-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-b border-gray-50">
                            <td class="py-3 font-medium">{{ $item->name }}</td>
                            <td class="py-3 text-sm text-gray-600">{{ $item->sku }}</td>
                            <td class="py-3 text-sm">{{ $item->quantity }}</td>
                            <td class="py-3 text-right font-medium">${{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Update Order</h3>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            @foreach(['pending', 'processing', 'packed', 'shipped', 'delivered', 'cancelled', 'refunded', 'returned'] as $status)
                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tracking Number</label>
                        <input type="text" name="tracking_number" value="{{ $order->tracking_number }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Admin Notes</label>
                    <textarea name="admin_notes" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">{{ $order->admin_notes }}</textarea>
                </div>

                <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                    Update Order
                </button>
            </form>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Order Timeline</h3>
            <div class="space-y-4">
                @foreach($order->statusHistory->sortByDesc('created_at') as $history)
                    <div class="flex gap-4">
                        <div class="w-3 h-3 bg-black rounded-full mt-1.5 shrink-0"></div>
                        <div>
                            <p class="font-medium">{{ ucfirst($history->status) }}</p>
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

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Summary -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Summary</h3>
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

        <!-- Customer -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Customer</h3>
            @if($order->user)
                <a href="{{ route('admin.customers.show', $order->user) }}" class="text-black hover:text-gray-600">
                    {{ $order->user->name }}
                </a>
                <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
            @else
                <p class="text-gray-500">Guest checkout</p>
            @endif
        </div>

        <!-- Payment -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Payment</h3>
            <div class="space-y-2 text-sm">
                <p><span class="text-gray-600">Method:</span> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                <p><span class="text-gray-600">Status:</span> {{ ucfirst($order->payment_status) }}</p>
            </div>
        </div>

        <!-- Addresses -->
        @if($order->billing_address)
            <div class="bg-white rounded-2xl p-6">
                <h3 class="text-lg font-bold mb-4">Billing Address</h3>
                <div class="text-sm text-gray-600">
                    <p>{{ $order->billing_address['name'] }}</p>
                    <p>{{ $order->billing_address['street'] }}</p>
                    <p>{{ $order->billing_address['city'] }}, {{ $order->billing_address['state'] }} {{ $order->billing_address['zip_code'] }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
