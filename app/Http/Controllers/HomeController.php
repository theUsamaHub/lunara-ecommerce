<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Review;
use App\Services\ProductService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index()
    {
        $featuredCategories = Category::active()->roots()
            ->with('children')
            ->limit(8)
            ->get();

        $featuredProducts = $this->productService->getFeatured(8);
        $trendingProducts = $this->productService->getTrending(8);
        $newArrivals = $this->productService->getNewArrivals(8);
        $bestSellers = $this->productService->getBestSellers(8);

        $featuredBrands = Brand::active()->limit(10)->get();

        $reviews = Review::approved()
            ->with('user', 'product')
            ->latest()
            ->limit(6)
            ->get();

        $banners = Banner::active()->position('home')->orderBy('sort_order')->get();

        return view('home', compact(
            'featuredCategories',
            'featuredProducts',
            'trendingProducts',
            'newArrivals',
            'bestSellers',
            'featuredBrands',
            'reviews',
            'banners'
        ));
    }
}
