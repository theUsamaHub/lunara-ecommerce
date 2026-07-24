<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'category', 'brand', 'min_price', 'max_price',
            'rating', 'in_stock', 'color', 'size', 'material',
            'search', 'sort', 'per_page',
        ]);

        $products = $this->productService->getFiltered($filters);

        return view('products.index', compact('products', 'filters'));
    }

    public function show(Product $product)
    {
        $product->load(['brand', 'categories', 'images', 'variants', 'reviews' => function ($query) {
            $query->approved()->with('user', 'images', 'replies')->latest();
        }]);

        $relatedProducts = Product::active()->published()
            ->where('id', '!=', $product->id)
            ->whereHas('categories', function ($q) use ($product) {
                $q->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->with(['brand', 'images'])
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
