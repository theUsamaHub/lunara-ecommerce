@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')
<div class="max-w-4xl">
    <h2 class="text-2xl font-bold mb-6">Create Product</h2>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Brand</label>
                    <select name="brand_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status *</label>
                    <select name="status" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Short Description</label>
                    <input type="text" name="short_description" value="{{ old('short_description') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" rows="6"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Pricing & Inventory</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Price *</label>
                    <input type="number" name="price" value="{{ old('price') }}" step="0.01" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Discount Price</label>
                    <input type="number" name="discount_price" value="{{ old('discount_price') }}" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tax Rate (%)</label>
                    <input type="number" name="tax_rate" value="{{ old('tax_rate', 0) }}" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Weight (kg)</label>
                    <input type="number" name="weight" value="{{ old('weight') }}" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Categories</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                @foreach($categories as $category)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                               {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-black focus:ring-black">
                        <span class="text-sm">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Images</h3>
            <input type="file" name="images[]" multiple accept="image/*"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
            <p class="text-xs text-gray-500 mt-1">You can select multiple images. First image will be the primary.</p>
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Options</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">Featured</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_trending" value="1" {{ old('is_trending') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">Trending</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">New Arrival</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">Best Seller</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                Create Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
