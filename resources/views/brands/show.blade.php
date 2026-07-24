<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Brand Header -->
        <div class="text-center mb-12">
            @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-32 h-32 mx-auto object-contain mb-6">
            @endif
            <h1 class="text-3xl font-bold mb-2">{{ $brand->name }}</h1>
            @if($brand->description)
                <p class="text-gray-600 max-w-2xl mx-auto">{{ $brand->description }}</p>
            @endif
        </div>

        <!-- Products -->
        <div class="flex justify-between items-center mb-6">
            <p class="text-gray-600">{{ $products->total() }} products</p>
        </div>

        @if($products->count())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-gray-500">No products from this brand yet.</p>
            </div>
        @endif
    </div>
</x-app-layout>
