<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
            'rating', 'in_stock', 'search', 'sort', 'per_page',
        ]);

        $products = $this->productService->getFiltered($filters);

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['brand', 'categories', 'images', 'variants', 'reviews' => function ($q) {
            $q->approved()->with('user')->latest()->limit(10);
        }]);

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }
}
