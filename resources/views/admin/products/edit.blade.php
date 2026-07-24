@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-4xl">
    <h2 class="text-2xl font-bold mb-6">Edit Product</h2>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Brand</label>
                    <select name="brand_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status *</label>
                    <select name="status" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ old('status', $product->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Short Description</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" rows="6"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Pricing & Inventory</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Price *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Discount Price</label>
                    <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tax Rate (%)</label>
                    <input type="number" name="tax_rate" value="{{ old('tax_rate', $product->tax_rate) }}" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Weight (kg)</label>
                    <input type="number" name="weight" value="{{ old('weight', $product->weight) }}" step="0.01"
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
                               {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-black focus:ring-black">
                        <span class="text-sm">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Current Images</h3>
            @if($product->images->count())
                <div class="grid grid-cols-4 gap-4 mb-4">
                    @foreach($product->images as $image)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="w-full h-24 object-cover rounded-lg">
                            @if($image->is_primary)
                                <span class="absolute top-1 left-1 bg-black text-white text-xs px-2 py-0.5 rounded">Primary</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
            <label class="block text-sm font-medium mb-1">Add More Images</label>
            <input type="file" name="images[]" multiple accept="image/*"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
        </div>

        <div class="bg-white rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Options</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">Featured</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_trending" value="1" {{ old('is_trending', $product->is_trending) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">Trending</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">New Arrival</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-sm">Best Seller</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
