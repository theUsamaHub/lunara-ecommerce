<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index()
    {
        $cart = $this->cartService->getCart()->load('items.product', 'items.variant');

        return response()->json([
            'success' => true,
            'data' => $cart,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? ProductVariant::findOrFail($request->variant_id) : null;

        $cart = $this->cartService->addItem($product, $request->quantity, $variant);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'data' => $cart,
        ]);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $cartItem = \App\Models\CartItem::findOrFail($itemId);
        $cart = $this->cartService->updateQuantity($cartItem, $request->quantity);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated',
            'data' => $cart,
        ]);
    }

    public function remove($itemId)
    {
        $cartItem = \App\Models\CartItem::findOrFail($itemId);
        $cart = $this->cartService->removeItem($cartItem);

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'data' => $cart,
        ]);
    }
}
