@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
<div class="max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Edit Brand</h2>

    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl p-6 mb-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $brand->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">{{ old('description', $brand->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Country</label>
                        <input type="text" name="country" value="{{ old('country', $brand->country) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Website</label>
                        <input type="url" name="website" value="{{ old('website', $brand->website) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Current Logo</label>
                    @if($brand->logo)
                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="" class="w-20 h-20 rounded-lg object-cover mb-2">
                    @endif
                    <input type="file" name="logo" accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-black focus:ring-black">
                        <span class="text-sm">Active</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                Update Brand
            </button>
            <a href="{{ route('admin.brands.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
