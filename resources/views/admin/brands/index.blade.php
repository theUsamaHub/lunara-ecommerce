@extends('layouts.admin')

@section('title', 'Brands')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Brands</h2>
    <a href="{{ route('admin.brands.create') }}" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">
        + Add Brand
    </a>
</div>

<div class="bg-white rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="text-left text-sm text-gray-500 bg-gray-50">
                <th class="px-6 py-3 font-medium">Brand</th>
                <th class="px-6 py-3 font-medium">Country</th>
                <th class="px-6 py-3 font-medium">Products</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brands as $brand)
                <tr class="border-t border-gray-100">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($brand->logo)
                                <img src="{{ asset('storage/' . $brand->logo) }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-bold text-gray-400">{{ substr($brand->name, 0, 2) }}</span>
                                </div>
                            @endif
                            <span class="font-medium">{{ $brand->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $brand->country ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $brand->products_count }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $brand->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $brand->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">No brands found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
