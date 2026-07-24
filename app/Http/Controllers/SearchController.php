<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $query = $request->input('q', '');

        $products = $this->productService->getFiltered([
            'search' => $query,
            'per_page' => 24,
        ]);

        return view('search.results', compact('products', 'query'));
    }

    public function suggestions(Request $request)
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = $this->productService->search($query, 5);

        return response()->json($products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->getEffectivePrice(),
                'image' => $product->images->first()?->image_path,
                'slug' => $product->slug,
            ];
        }));
    }
}
