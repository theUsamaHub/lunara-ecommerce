<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\PaymentMethod;
use App\Services\CartService;
use App\Services\CouponService;
use App\Services\GiftCardService;
use App\Services\OrderService;
use App\Services\ShippingService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService,
        protected ShippingService $shippingService,
        protected CouponService $couponService,
        protected GiftCardService $giftCardService
    ) {}

    public function index()
    {
        $cart = $this->cartService->getCart()->load('items.product', 'items.variant');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        $paymentMethods = PaymentMethod::active()->get();
        $addresses = auth()->check() ? auth()->user()->addresses : collect();

        // Get shipping rates
        $shippingRates = collect();
        if (auth()->check() && auth()->user()->addresses->count()) {
            $defaultAddress = auth()->user()->addresses->firstWhere('is_default') ?? auth()->user()->addresses->first();
            if ($defaultAddress) {
                $shippingRates = $this->shippingService->getAvailableRates([
                    'country' => $defaultAddress->country,
                    'state' => $defaultAddress->state,
                ]);
            }
        }

        return view('checkout.index', compact('cart', 'paymentMethods', 'addresses', 'shippingRates'));
    }

    public function store(CheckoutRequest $request)
    {
        $cart = $this->cartService->getCart()->load('items.product', 'items.variant');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        // Apply coupon if provided
        $couponId = null;
        $couponCode = null;
        if ($request->coupon_code) {
            $couponResult = $this->couponService->validate(
                $request->coupon_code,
                $cart->getSubtotal(),
                auth()->id()
            );

            if (!$couponResult['valid']) {
                return back()->with('error', $couponResult['message']);
            }
            $couponId = $couponResult['coupon']->id;
            $couponCode = $request->coupon_code;
        }

        // Apply gift card if provided
        $giftCardId = null;
        $giftCardCode = null;
        if ($request->gift_card_code) {
            $giftCardResult = $this->giftCardService->validate(
                $request->gift_card_code,
                $cart->getSubtotal()
            );

            if (!$giftCardResult['valid']) {
                return back()->with('error', $giftCardResult['message']);
            }
            $giftCardId = $giftCardResult['gift_card']->id;
            $giftCardCode = $request->gift_card_code;
        }

        // Create order
        $order = $this->orderService->createOrder($cart, [
            'payment_method' => $request->payment_method,
            'billing_address' => $request->billing_address,
            'shipping_address' => $request->shipping_address,
            'shipping_method' => $request->shipping_method ?? 'standard',
            'shipping_amount' => $request->shipping_amount ?? 0,
            'notes' => $request->notes,
            'coupon_id' => $couponId,
            'coupon_code' => $couponCode,
            'gift_card_id' => $giftCardId,
            'gift_card_code' => $giftCardCode,
        ]);

        // Apply coupon discount
        if ($couponId && isset($couponResult)) {
            $this->couponService->apply($order, $couponResult['coupon']);
        }

        // Apply gift card discount
        if ($giftCardId && isset($giftCardResult)) {
            $this->giftCardService->applyToOrder($order, $giftCardResult['gift_card']);
        }

        // Handle different payment methods
        if ($request->payment_method === 'stripe') {
            return redirect()->route('checkout.payment', $order);
        }

        if ($request->payment_method === 'paypal') {
            // PayPal redirect logic would go here
            return redirect()->route('orders.show', $order)
                ->with('success', 'Order placed! Please complete payment via PayPal.');
        }

        // COD or other methods
        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully! Your order number is ' . $order->order_number);
    }

    public function payment(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Create Stripe payment intent
        $gateway = \App\Services\Payment\PaymentGatewayFactory::make('stripe');
        $result = $gateway->processPayment($order, []);

        if (!$result['success']) {
            return redirect()->route('checkout.index')
                ->with('error', $result['message'] ?? 'Payment failed');
        }

        $clientSecret = $result['client_secret'];

        return view('checkout.payment', compact('order', 'clientSecret'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $cart = $this->cartService->getCart();
        $result = $this->couponService->validate(
            $request->code,
            $cart->getSubtotal(),
            auth()->id()
        );

        return response()->json($result);
    }

    public function applyGiftCard(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $cart = $this->cartService->getCart();
        $result = $this->giftCardService->validate(
            $request->code,
            $cart->getSubtotal()
        );

        return response()->json($result);
    }
}
