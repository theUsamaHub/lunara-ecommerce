@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Customers</h2>
</div>

<!-- Search -->
<div class="bg-white rounded-2xl p-4 mb-6">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="flex gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customers..."
               class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
        <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Search</button>
    </form>
</div>

<!-- Customers Table -->
<div class="bg-white rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="text-left text-sm text-gray-500 bg-gray-50">
                <th class="px-6 py-3 font-medium">Customer</th>
                <th class="px-6 py-3 font-medium">Email</th>
                <th class="px-6 py-3 font-medium">Orders</th>
                <th class="px-6 py-3 font-medium">Joined</th>
                <th class="px-6 py-3 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
                <tr class="border-t border-gray-100">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">{{ substr($customer->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium">{{ $customer->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $customer->email }}</td>
                    <td class="px-6 py-4 text-sm">{{ $customer->orders_count }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $customer->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-gray-600 hover:text-black text-sm">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">No customers found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $customers->withQueryString()->links() }}
</div>
@endsection
