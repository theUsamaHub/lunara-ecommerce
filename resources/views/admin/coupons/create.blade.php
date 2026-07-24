@extends('layouts.admin')

@section('title', 'Create Coupon')

@section('content')
<div class="max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Create Coupon</h2>

    <form action="{{ route('admin.coupons.store') }}" method="POST">
        @csrf

        <div class="bg-white rounded-2xl p-6 mb-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Coupon Code *</label>
                    <input type="text" name="code" value="{{ old('code') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black uppercase">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Type *</label>
                        <select name="type" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed Amount</option>
                            <option value="free_shipping">Free Shipping</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Value *</label>
                        <input type="number" name="value" value="{{ old('value', 0) }}" step="0.01" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Minimum Purchase</label>
                        <input type="number" name="min_purchase" value="{{ old('min_purchase') }}" step="0.01"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Maximum Discount</label>
                        <input type="number" name="max_discount" value="{{ old('max_discount') }}" step="0.01"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Usage Limit</label>
                        <input type="number" name="usage_limit" value="{{ old('usage_limit') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Per Customer Limit</label>
                        <input type="number" name="per_customer_limit" value="{{ old('per_customer_limit') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Start Date</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">End Date</label>
                        <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-black focus:ring-black">
                        <span class="text-sm">Active</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                Create Coupon
            </button>
            <a href="{{ route('admin.coupons.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
