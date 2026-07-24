@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Categories</h2>
    <a href="{{ route('admin.categories.create') }}" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">
        + Add Category
    </a>
</div>

<div class="bg-white rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="text-left text-sm text-gray-500 bg-gray-50">
                <th class="px-6 py-3 font-medium">Category</th>
                <th class="px-6 py-3 font-medium">Parent</th>
                <th class="px-6 py-3 font-medium">Products</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr class="border-t border-gray-100">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <span class="text-lg">{{ $category->icon ?? '📦' }}</span>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium">{{ $category->name }}</p>
                                @if($category->children->count())
                                    <p class="text-xs text-gray-500">{{ $category->children->count() }} subcategories</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $category->parent->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $category->products_count }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>

                @foreach($category->children as $child)
                    <tr class="border-t border-gray-50 bg-gray-50">
                        <td class="px-6 py-4 pl-12">
                            <p class="text-sm">{{ $child->name }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $category->name }}</td>
                        <td class="px-6 py-4 text-sm">{{ $child->products_count ?? 0 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $child->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $child->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $child) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $child) }}" method="POST"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">No categories found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
