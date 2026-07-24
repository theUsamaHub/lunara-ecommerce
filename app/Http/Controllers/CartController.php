<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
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

        return view('cart.index', compact('cart'));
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

        $this->cartService->addItem($product, $request->quantity, $variant);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'cart_count' => $this->cartService->getItemCount(),
            ]);
        }

        return back()->with('success', 'Product added to cart');
    }

    public function update(CartItem $item, Request $request)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $this->cartService->updateQuantity($item, $request->quantity);

        if ($request->expectsJson()) {
            $cart = $this->cartService->getCart()->fresh('items');
            return response()->json([
                'success' => true,
                'cart_count' => $this->cartService->getItemCount(),
                'subtotal' => $cart->getSubtotal(),
            ]);
        }

        return back()->with('success', 'Cart updated');
    }

    public function remove(CartItem $item, Request $request)
    {
        $this->cartService->removeItem($item);

        if ($request->expectsJson()) {
            $cart = $this->cartService->getCart()->fresh('items');
            return response()->json([
                'success' => true,
                'cart_count' => $this->cartService->getItemCount(),
                'subtotal' => $cart->getSubtotal(),
            ]);
        }

        return back()->with('success', 'Item removed from cart');
    }
}
