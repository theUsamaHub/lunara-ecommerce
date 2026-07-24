<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-8">All Brands</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="group bg-white border border-gray-200 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
                    @if($brand->logo)
                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-20 h-20 mx-auto object-contain mb-4">
                    @else
                        <div class="w-20 h-20 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <span class="text-2xl font-bold text-gray-400">{{ substr($brand->name, 0, 2) }}</span>
                        </div>
                    @endif
                    <h3 class="font-semibold mb-1 group-hover:text-gray-600 transition-colors">{{ $brand->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $brand->products_count }} products</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
