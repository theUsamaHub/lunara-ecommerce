<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-black">Home</a>
            <span>/</span>
            @if($category->parent)
                <a href="{{ route('categories.show', $category->parent) }}" class="hover:text-black">{{ $category->parent->name }}</a>
                <span>/</span>
            @endif
            <span class="text-gray-900">{{ $category->name }}</span>
        </nav>

        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-gray-600">{{ $category->description }}</p>
            @endif
        </div>

        <!-- Subcategories -->
        @if($category->children->count())
            <div class="mb-8">
                <div class="flex gap-4 overflow-x-auto pb-4">
                    @foreach($category->children as $child)
                        <a href="{{ route('categories.show', $child) }}"
                           class="shrink-0 px-4 py-2 bg-gray-100 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                            {{ $child->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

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
                <p class="text-gray-500">No products in this category yet.</p>
            </div>
        @endif
    </div>
</x-app-layout>
