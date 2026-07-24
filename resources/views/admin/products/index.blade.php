@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Products</h2>
    <a href="{{ route('admin.products.create') }}" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">
        + Add Product
    </a>
</div>

<!-- Search & Filter -->
<div class="bg-white rounded-2xl p-4 mb-6">
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
               class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
        <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
        </select>
        <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Search</button>
    </form>
</div>

<!-- Products Table -->
<div class="bg-white rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="text-left text-sm text-gray-500 bg-gray-50">
                <th class="px-6 py-3 font-medium">Product</th>
                <th class="px-6 py-3 font-medium">SKU</th>
                <th class="px-6 py-3 font-medium">Price</th>
                <th class="px-6 py-3 font-medium">Stock</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr class="border-t border-gray-100">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden shrink-0">
                                @if($product->images->count())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-sm">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $product->brand->name ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $product->sku }}</td>
                    <td class="px-6 py-4 font-medium">${{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="text-sm {{ $product->stock <= 10 ? 'text-red-600' : 'text-gray-600' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ match($product->status) {
                                'active' => 'bg-green-100 text-green-800',
                                'draft' => 'bg-yellow-100 text-yellow-800',
                                'archived' => 'bg-gray-100 text-gray-800',
                                default => 'bg-gray-100 text-gray-800',
                            } }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">No products found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $products->withQueryString()->links() }}
</div>
@endsection
