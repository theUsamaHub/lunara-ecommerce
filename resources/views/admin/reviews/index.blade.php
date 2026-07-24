@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Reviews</h2>
</div>

<!-- Filter -->
<div class="bg-white rounded-2xl p-4 mb-6">
    <form action="{{ route('admin.reviews.index') }}" method="GET" class="flex gap-4">
        <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-black">
            <option value="">All Status</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
        </select>
        <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Filter</button>
    </form>
</div>

<!-- Reviews List -->
<div class="space-y-4">
    @forelse($reviews as $review)
        <div class="bg-white rounded-2xl p-6">
            <div class="flex items-start justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        @if($review->is_approved)
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full">Approved</span>
                        @else
                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full">Pending</span>
                        @endif
                        @if($review->is_verified_purchase)
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full">Verified</span>
                        @endif
                    </div>
                    @if($review->title)
                        <h4 class="font-medium">{{ $review->title }}</h4>
                    @endif
                    <p class="text-gray-600 text-sm mt-1">{{ $review->body }}</p>
                    <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
                        <span>By {{ $review->user->name }}</span>
                        <span>for {{ $review->product->name }}</span>
                        <span>{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    @if(!$review->is_approved)
                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-700 text-sm">Approve</button>
                        </form>
                    @else
                        <form action="{{ route('admin.reviews.reject', $review) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-yellow-600 hover:text-yellow-700 text-sm">Reject</button>
                        </form>
                    @endif
                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                          onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl p-12 text-center text-gray-500">
            No reviews found
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $reviews->withQueryString()->links() }}
</div>
@endsection
