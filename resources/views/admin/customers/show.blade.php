@extends('layouts.admin')

@section('title', 'Customer: ' . $user->name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
        <p class="text-gray-500 text-sm">{{ $user->email }}</p>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4">
        <p class="text-sm text-gray-500">Total Orders</p>
        <p class="text-2xl font-bold">{{ $user->orders_count }}</p>
    </div>
    <div class="bg-white rounded-2xl p-4">
        <p class="text-sm text-gray-500">Total Spent</p>
        <p class="text-2xl font-bold">${{ number_format($user->orders->sum('total'), 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl p-4">
        <p class="text-sm text-gray-500">Reviews</p>
        <p class="text-2xl font-bold">{{ $user->reviews_count }}</p>
    </div>
    <div class="bg-white rounded-2xl p-4">
        <p class="text-sm text-gray-500">Wishlist Items</p>
        <p class="text-2xl font-bold">{{ $user->wishlists_count }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Recent Orders</h3>
        @if($user->orders->count())
            <div class="space-y-3">
                @foreach($user->orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div>
                            <p class="font-medium text-sm">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium">${{ number_format($order->total, 2) }}</p>
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ match($order->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    default => 'bg-gray-100 text-gray-800',
                                } }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No orders yet</p>
        @endif
    </div>

    <!-- Addresses -->
    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Addresses</h3>
        @if($user->addresses->count())
            <div class="space-y-3">
                @foreach($user->addresses as $address)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-medium text-sm">{{ ucfirst($address->type) }}</span>
                            @if($address->is_default)
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full">Default</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600">{{ $address->getFullAddress() }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No addresses saved</p>
        @endif
    </div>
</div>
@endsection
