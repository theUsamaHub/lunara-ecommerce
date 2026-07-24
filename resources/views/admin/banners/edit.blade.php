@extends('layouts.admin')

@section('title', 'Edit Banner')

@section('content')
<div class="max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Edit Banner</h2>

    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl p-6 mb-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $banner->title) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Link</label>
                    <input type="url" name="link" value="{{ old('link', $banner->link) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Current Image</label>
                    @if($banner->image)
                        <img src="{{ asset('storage/' . $banner->image) }}" alt="" class="w-full h-32 object-cover rounded-lg mb-2">
                    @endif
                    <input type="file" name="image" accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Position *</label>
                        <select name="position" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            <option value="home" {{ old('position', $banner->position) === 'home' ? 'selected' : '' }}>Home</option>
                            <option value="category" {{ old('position', $banner->position) === 'category' ? 'selected' : '' }}>Category</option>
                            <option value="footer" {{ old('position', $banner->position) === 'footer' ? 'selected' : '' }}>Footer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-black focus:ring-black">
                        <span class="text-sm">Active</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                Update Banner
            </button>
            <a href="{{ route('admin.banners.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
