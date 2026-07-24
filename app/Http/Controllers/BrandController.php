<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::active()->withCount('products')->get();

        return view('brands.index', compact('brands'));
    }

    public function show(Brand $brand)
    {
        $products = Product::active()->published()
            ->where('brand_id', $brand->id)
            ->with(['images', 'categories'])
            ->paginate(12);

        return view('brands.show', compact('brand', 'products'));
    }
}
