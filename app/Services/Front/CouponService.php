<?php

namespace App\Services\Front;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class CouponService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function applyCoupon(string $rawCode): array
    {
        $code = strtoupper(trim((string) $rawCode));

        if ($code === '') {
            // Clear any previously applied coupon using the expected session keys
            Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            $cart = $this->cartService->getCart();

            return [
                'status' => false,
                'message' => 'Coupon code is required.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }

        $coupon = Coupon::where('coupon_code', $code)->where('status', 1)->first();
        if (!$coupon) {
            Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            $cart = $this->cartService->getCart();

            return [
                'status' => false,
                'message' => 'Invalid coupon code.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }

        // Normalize coupon properties that may be stored as JSON or arrays
        $couponCategories = [];
        if (!empty($coupon->categories)) {
            if (is_array($coupon->categories)) {
                $couponCategories = $coupon->categories;
            } else {
                $couponCategories = json_decode($coupon->categories, true) ?: (array) $coupon->categories;
            }
        }
        $couponUsers = [];
        if (!empty($coupon->users)) {
            if (is_array($coupon->users)) {
                $couponUsers = $coupon->users;
            } else {
                $couponUsers = json_decode($coupon->users, true) ?: (array) $coupon->users;
            }
        }
        // Normalize brands if you use them later
        $couponBrands = [];
        if (!empty($coupon->brands)) {
            if (is_array($coupon->brands)) {
                $couponBrands = $coupon->brands;
            } else {
                $couponBrands = json_decode($coupon->brands, true) ?: (array) $coupon->brands;
            }
        }
        // expired check (make safe with Carbon)
        if (!empty($coupon->expiry_date)) {
            try {
                $expiry = \Carbon\Carbon::parse($coupon->expiry_date)->endOfDay();
                if (\Carbon\Carbon::now()->gt($expiry)) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                    $cart = $this->cartService->getCart();
                    return [
                        'status' => false,
                        'message' => 'This coupon has expired.',
                        'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                        'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                        'total_cart_items' => totalCartItems(),
                    ];
                }
            } catch (\Throwable $e) {
                Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                $cart = $this->cartService->getCart();
                return [
                    'status' => false,
                    'message' => 'Invalid coupon has expired.',
                    'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                    'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                    'total_cart_items' => totalCartItems(),
                ];
            }
        }
        // global usage cap
        if (!empty($coupon->total_usage_limit) && (int)$coupon->usage_count >= (int)$coupon->total_usage_limit) {
            Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            $cart = $this->cartService->getCart();
            return [
                'status' => false,
                'message' => 'This coupon has reached its maximum usage limit.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }
        // per-user usage cap (if applicable)
        if (!empty($coupon->usage_limit_per_user) && (int)$coupon->usage_limit_per_user > 0) {
            if (Auth::check()) {
                $userUses = DB::table('coupon_usages')
                    ->where('coupon_id', $coupon->id)
                    ->where('user_id', Auth::id())
                    ->count();

                if ($userUses >= (int)$coupon->usage_limit_per_user) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                    $cart = $this->cartService->getCart();
                    return [
                        'status' => false,
                        'message' => 'You have reached the maximum usage limit for this coupon.',
                        'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                        'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                        'total_cart_items' => totalCartItems(),
                    ];
                }
            }
        }
        // Get current cart and subtotal
        $cart = $this->cartService->getCart();
        $subtotal = (float) ($cart['subtotal'] ?? 0);
        $cartQtyTotal = array_sum(array_column($cart['items'], 'qty'));

        // min max cart value checks
        if (!empty($coupon->min_cart_value) && $subtotal < (float)$coupon->min_cart_value) {
            Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            return [
                'status' => false,
                'message' => 'Cart total is less than the minimum required to apply this coupon.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }
        if (!empty($coupon->max_cart_value) && $subtotal > (float)$coupon->max_cart_value) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            return [
                'status' => false,
                'message' => 'Cart total exceeds the maximum allowed to apply this coupon.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }

        // min / max quantity checks(if present)
        if (!empty($coupon->min_qty) && $cartQtyTotal < (int)$coupon->min_qty) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            return [
                'status' => false,
                'message' => 'Cart quantity is less than the minimum required to apply this coupon.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }
        if (!empty($coupon->max_qty) && $cartQtyTotal > (int)$coupon->max_qty) {
            Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
            return [
                'status' => false,
                'message' => 'Cart quantity exceeds the maximum allowed to apply this coupon.',
                'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                'total_cart_items' => totalCartItems(),
            ];
        }

        // Category applicability check(if coupon restricted to categories)
        if (!empty($couponCategories)) {
            $allowedCatIds = array_map('strval', $couponCategories); // Compare as strings
            $matches = false;
            foreach ($cart['items'] as $item) {
                $p = Product::select('id', 'category_id')->find($item['product_id']);
                if ($p && in_array((string)$p->category_id, $allowedCatIds, true)) {
                    $matches = true;
                    break;
                }
            }
            if (!$matches) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                return [
                    'status' => false,
                    'message' => 'No products in the cart are eligible for this coupon.',
                    'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                    'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                    'total_cart_items' => totalCartItems(),
                ];
            }
        }
        // User applicability check
        if (!empty($couponUsers)) {
            if (!Auth::check()) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                $cart = $this->cartService->getCart();
                return [
                    'status' => false,
                    'message' => 'You must be logged in to use this coupon.',
                    'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                    'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                    'total_cart_items' => totalCartItems(),
                ];
            }

            $userIdOrEmail = Auth::id();
            $userEmail = Auth::user()->email ?? null;

            // normalize coupons users for comparison(strings)
            $normalizedUsers = array_map('strval', $couponUsers);
            if (!in_array((string)$userIdOrEmail, $normalizedUsers, true) && !($userEmail && in_array($userEmail, $normalizedUsers, true))) {
                Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                $cart = $this->cartService->getCart();
                return [
                    'status' => false,
                    'message' => 'You are not eligible to use this coupon.',
                    'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
                    'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
                    'total_cart_items' => totalCartItems(),
                ];
            }
        }
        // Compute discount
        $discount = 0.0;
        $amountType = strtolower((string)$coupon->amount_type ?? 'fixed');

        if ($amountType === 'percentage' || $amountType === 'percent') {
            $discount = round($subtotal * (float)$coupon->amount / 100.0, 2);
            // cap at max_discount if set
            if (!empty($coupon->max_discount) && (float)$coupon->max_discount > 0) {
                $discount = min($discount, (float)$coupon->max_discount);
            }
        } else {
            // fixed amount
            $discount = min((float)$coupon->amount, $subtotal);
        }
        // Persist applied coupon to session(so cart refresh uses it)
        // Write coupon info with the same session keys the CartService expects
        Session::put('apply_coupon', $coupon->coupon_code);
        Session::put('apply_coupon_id', $coupon->id);
        Session::put('apply_coupon_discount', $discount);

        // Recompute cart fragments after setting session
        $cartAfter = $this->cartService->getCart();

        return [
            'status' => true,
            'message' => 'Coupon applied successfully.',
            'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cartAfter['items']])->render(),
            'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cartAfter['subtotal'], 'discount' => $discount, 'total' => $cartAfter['total']])->render(),
            'total_cart_items' => totalCartItems(),
        ];
    }

    public function removeCoupon(): array
    {
        Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
        $cart = $this->cartService->getCart();

        return [
            'status' => true,
            'message' => 'Coupon removed successfully.',
            'items_html' => View::make('front.cart.ajax_cart_items', ['cartItems' => $cart['items']])->render(),
            'summary_html' => View::make('front.cart.ajax_cart_summary', ['subtotal' => $cart['subtotal'], 'discount' => 0, 'total' => $cart['total']])->render(),
            'total_cart_items' => totalCartItems(),
        ];
    }
}