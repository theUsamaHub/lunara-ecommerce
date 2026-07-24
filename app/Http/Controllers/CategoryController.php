<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $category->load('parent', 'children');

        $products = Product::active()->published()
            ->whereHas('categories', function ($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->with(['brand', 'images'])
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }
}
