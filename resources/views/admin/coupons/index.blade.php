@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Coupons</h2>
    <a href="{{ route('admin.coupons.create') }}" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">
        + Add Coupon
    </a>
</div>

<div class="bg-white rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="text-left text-sm text-gray-500 bg-gray-50">
                <th class="px-6 py-3 font-medium">Code</th>
                <th class="px-6 py-3 font-medium">Type</th>
                <th class="px-6 py-3 font-medium">Value</th>
                <th class="px-6 py-3 font-medium">Usage</th>
                <th class="px-6 py-3 font-medium">Expires</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($coupons as $coupon)
                <tr class="border-t border-gray-100">
                    <td class="px-6 py-4 font-mono font-medium">{{ $coupon->code }}</td>
                    <td class="px-6 py-4 text-sm capitalize">{{ $coupon->type }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($coupon->type === 'percentage')
                            {{ $coupon->value }}%
                        @elseif($coupon->type === 'free_shipping')
                            Free Shipping
                        @else
                            ${{ number_format($coupon->value, 2) }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        {{ $coupon->times_used }}
                        @if($coupon->usage_limit)
                            / {{ $coupon->usage_limit }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $coupon->isValid() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $coupon->isValid() ? 'Active' : 'Expired' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete this coupon?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">No coupons found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
