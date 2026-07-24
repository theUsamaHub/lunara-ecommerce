<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())
            ->with('product.images', 'product.brand')
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Product $product, Request $request)
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $added = false;
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ]);
            $added = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $added ? 'Added to wishlist' : 'Removed from wishlist',
            ]);
        }

        return back()->with('success', $added ? 'Added to wishlist' : 'Removed from wishlist');
    }
}
