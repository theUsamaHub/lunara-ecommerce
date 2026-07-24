@extends('layouts.admin')

@section('title', 'Banners')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Banners</h2>
    <a href="{{ route('admin.banners.create') }}" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">
        + Add Banner
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($banners as $banner)
        <div class="bg-white rounded-2xl overflow-hidden">
            @if($banner->image)
                <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-full h-40 object-cover">
            @else
                <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
            @endif
            <div class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-medium">{{ $banner->title }}</h3>
                    <span class="px-2 py-1 text-xs rounded-full {{ $banner->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $banner->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-3">Position: {{ ucfirst($banner->position) }}</p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.banners.edit', $banner) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                          onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-2 bg-white rounded-2xl p-12 text-center text-gray-500">
            No banners found
        </div>
    @endforelse
</div>
@endsection
