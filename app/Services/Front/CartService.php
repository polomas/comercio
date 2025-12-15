<?php

namespace App\Services\Front;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductsAttribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class CartService
{
    public function addToCart(array $data): array
    {
        $product = Product::find($data['product_id']);
        if (!$product || $product->status == 0) {
            return ['status' => false, 'message' => 'Product is not available!'];
        }

        $productStock = ProductsAttribute::productStock($data['product_id'], $data['size']);
        if ($data['qty'] > $productStock) {
            return ['status' => false, 'message' => 'Required Quantity is not available!', 'max_qty' => (int)$productStock];
        }

        $session_id = Session::get('session_id');
        if (empty($session_id)) {
            $session_id = Session::getId();
            Session::put('session_id', $session_id);
        }

        if (Auth::check()) {
            $user_id = Auth::id();
            $count = Cart::where([
                'product_id' => $data['product_id'],
                'product_size' => $data['size'],
                'user_id' => $user_id
            ])->count();
        } else {
            $user_id = 0;
            $count = Cart::where([
                'product_id' => $data['product_id'],
                'product_size' => $data['size'],
                'session_id' => $session_id
            ])->count();
        }

        if ($count > 0) {
            return ['status' => false, 'message' => 'Product already exists in Cart'];
        }

        $item = new Cart();
        $item->session_id = $session_id;
        $item->user_id = $user_id;
        $item->product_id = $data['product_id'];
        $item->product_size = $data['size'];
        $item->product_qty = $data['qty'];
        $item->save();

        $cart = $this->getCart();
        $itemsHtml = View::make('front.cart.ajax_cart_items', [
            'cartItems' => $cart['items'],
        ])->render();
        $summaryHtml = View::make('front.cart.ajax_cart_summary', [
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'],
            'wallet_discount' => $cart['wallet_discount'] ?? 0, // ✅ AGREGADO: wallet discount
            'total' => $cart['total']
        ])->render();

        // Prepare simple items data to update client states (max_qty, qty)
        $itemsData = array_map(function ($it) {
            return [
                'cart_id' => $it['cart_id'],
                'qty' => $it['qty'],
                'max_qty' => $it['max_qty'] ?? 0,
            ];
        }, $cart['items']);

        return [
            'status' => true,
            'message' => 'Product added successfully in Cart!',
            'totalCartItems' => totalCartItems(),
            'items_html' => $itemsHtml,
            'summary_html' => $summaryHtml,
            'cart_data' => [ // ✅ AGREGADO: Datos adicionales para el frontend
                'subtotal' => $cart['subtotal'],
                'discount' => $cart['discount'],
                'wallet_discount' => $cart['wallet_discount'] ?? 0,
                'total' => $cart['total']
            ]
            , 'items_data' => $itemsData
        ];
    }

    public function updateQty(int $cartId, int $qty): array
    {
        if ($qty < 1) {
            return ['status' => false, 'message' => 'Quantity must be at least 1'];
        }

        $row = $this->currentCartQuery()->where('id', $cartId)->first();
        if (!$row) {
            return ['status' => false, 'message' => 'Cart item not found'];
        }

        $size = $row->product_size;
            if ($size === 'NA') {
                $productStock = Product::where('id', $row->product_id)->value('stock') ?? 0;
            } else {
                $productStock = ProductsAttribute::productStock($row->product_id, $size);
            }

        if ($qty > (int)$productStock) {
            return ['status' => false, 'message' => 'Required quantity is not available', 'max_qty' => (int)$productStock];
        }

        $row->product_qty = $qty;
        $row->save();

        $cart = $this->getCart();
        $itemsHtml = View::make('front.cart.ajax_cart_items', [
            'cartItems' => $cart['items'],
        ])->render();
        $summaryHtml = View::make('front.cart.ajax_cart_summary', [
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'],
            'wallet_discount' => $cart['wallet_discount'] ?? 0, // ✅ AGREGADO
            'total' => $cart['total']
        ])->render();

        $itemsData = array_map(function ($it) {
            return [
                'cart_id' => $it['cart_id'],
                'qty' => $it['qty'],
                'max_qty' => $it['max_qty'] ?? 0,
            ];
        }, $cart['items']);

        return [
            'status' => true,
            'message' => 'Cart updated successfully!',
            'totalCartItems' => totalCartItems(),
            'items_html' => $itemsHtml,
            'summary_html' => $summaryHtml,
            'cart_data' => [ // ✅ AGREGADO
                'subtotal' => $cart['subtotal'],
                'discount' => $cart['discount'],
                'wallet_discount' => $cart['wallet_discount'] ?? 0,
                'total' => $cart['total']
            ]
            , 'items_data' => $itemsData
        ];
    }

    public function removeItem(int $cartId): array
    {
        $deleted = $this->currentCartQuery()->where('id', $cartId)->delete();

        $cart = $this->getCart();
        $itemsHtml = View::make('front.cart.ajax_cart_items', [
            'cartItems' => $cart['items'],
        ])->render();
        $summaryHtml = View::make('front.cart.ajax_cart_summary', [
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'],
            'wallet_discount' => $cart['wallet_discount'] ?? 0, // ✅ AGREGADO
            'total' => $cart['total']
        ])->render();

        $itemsData = array_map(function ($it) {
            return [
                'cart_id' => $it['cart_id'],
                'qty' => $it['qty'],
                'max_qty' => $it['max_qty'] ?? 0,
            ];
        }, $cart['items']);

        return $deleted ? [
            'status' => true,
            'message' => 'Item removed from Cart!',
            'totalCartItems' => totalCartItems(),
            'items_html' => $itemsHtml,
            'summary_html' => $summaryHtml,
            'cart_data' => [ // ✅ AGREGADO
                'subtotal' => $cart['subtotal'],
                'discount' => $cart['discount'],
                'wallet_discount' => $cart['wallet_discount'] ?? 0,
                'total' => $cart['total']
            ]
            , 'items_data' => $itemsData
        ] : [
            'status' => false,
            'message' => 'Unable to remove item'
        ];
    }

    protected function currentCartQuery()
    {
        $sessionId = Session::get('session_id');
        if (!$sessionId) {
            $sessionId = Session::getId();
            Session::put('session_id', $sessionId);
        }
        $q = Cart::query();
        if (Auth::check()) {
            $q->where('user_id', Auth::id());
        } else {
            $q->where('session_id', $sessionId);
        }
        return $q;
    }
    public function getCart(): array
    {
        $rows = $this->currentCartQuery()
            ->with(['product' => function ($q) {
                $q->with('product_images', 'category');
            }])
            ->orderBy('id', 'desc')
            ->get();

        $items = [];
        $subtotal = 0;

        foreach ($rows as $row) {
            $product = $row->product;
            if (!$product) continue;

            // Compute unit price based on attribute price or product final price
            $pricing = Product::getAttributePrice($product->id, $row->product_size);
            $unit = ($pricing['status'] ?? false)
                ? ($pricing['final_price'] ?? $pricing['product_price'])
                : ($product->final_price ?? $product->product_price);
            $unit = (float)$unit;

            // image selection
            $fallBackImage = asset('front/images/products/no_image.png');
            if (!empty($product->main_image)) {
                $image = asset('product-image/medium/' . $product->main_image);
            } elseif (!empty($product->product_images) && !empty($product->product_images[0]['image'])) {
                $image = asset('product-image/medium/' . $product->product_images[0]['image']);
            } else {
                $image = $fallBackImage;
            }

            // Determine available stock for this cart item (max quantity)
            if ($row->product_size === 'NA') {
                $productStock = Product::where('id', $row->product_id)->value('stock') ?? 0;
            } else {
                $productStock = ProductsAttribute::productStock($row->product_id, $row->product_size);
            }

            $lineTotal = $unit * (int)$row->product_qty;
            $subtotal += $lineTotal;

            $items[] = [
                'cart_id' => $row->id,
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'product_url' => $product->product_url,
                'image' => $image,
                'size' => $row->product_size,
                'qty' => (int)$row->product_qty,
                'max_qty' => (int)$productStock,
                'unit_price' => $unit,
                'line_total' => $lineTotal,
                'category_id' => $product->category_id ?? null,
            ];
        }

        $couponDiscount = 0.0;
        $appliedCouponId = session('apply_coupon_id');

        // ✅ CALCULAR DESCUENTO DE CUPÓN
        if ($appliedCouponId) {
            $coupon = \App\Models\Coupon::find($appliedCouponId);
            if (
                !$coupon || !$coupon->status ||
                ($coupon->expiry_date && now()->gt(\Carbon\Carbon::parse($coupon->expiry_date)->endOfDay()))
            ) {
                Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                $coupon = null;
            } else {
                $applicableAmount = $subtotal;
                if (!empty($coupon->categories)) {
                    $allowedCats = $coupon->categories;

                    if (is_string($allowedCats)) {
                        $decoded = @json_decode($allowedCats, true);
                        if (is_array($decoded)) $allowedCats = $decoded;
                    }

                    if (is_array($allowedCats) && count($allowedCats) > 0) {
                        $applicableAmount = 0;
                        foreach ($items as $it) {
                            if (!empty($it['category_id']) && in_array($it['category_id'], $allowedCats)) {
                                $applicableAmount += $it['line_total'];
                            }
                        }
                    }
                }

                if (!empty($coupon->min_cart_value) && $subtotal < (float)$coupon->min_cart_value) {
                    Session::forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                    $coupon = null;
                } else {
                    if ($coupon) {
                        if ($coupon->amount_type == 'percentage') {
                            $couponDiscount = round($applicableAmount * ($coupon->amount / 100), 2);
                        } else {
                            $couponDiscount = min((float)$coupon->amount, $applicableAmount);
                        }

                        if (!empty($coupon->max_discount)) {
                            $couponDiscount = min($couponDiscount, (float)$coupon->max_discount);
                        }

                        Session::put('apply_coupon_discount', $couponDiscount);
                    }
                }
            }
        }

        // ✅ CALCULAR DESCUENTO DE WALLET (NUEVO)
        $walletDiscount = 0.0;
        $appliedWalletAmount = session('applied_wallet_amount', 0.0);

        if ($appliedWalletAmount > 0) {
            // El subtotal después del cupón
            $amountAfterCoupon = max(0, $subtotal - $couponDiscount);

            // Aplicar wallet discount sobre el amount después del cupón
            $walletDiscount = min($appliedWalletAmount, $amountAfterCoupon);

            // Actualizar session con el monto realmente aplicado (puede ser menor si no hay suficiente subtotal)
            if ($walletDiscount != $appliedWalletAmount) {
                Session::put('applied_wallet_amount', $walletDiscount);
            }
        }

        $subtotal = (float)$subtotal;
        $couponDiscount = (float)$couponDiscount;
        $walletDiscount = (float)$walletDiscount;

        // ✅ CALCULAR TOTAL ANTES DE IMPUESTO: subtotal - cupón - wallet
        $baseTotal = max(0, $subtotal - $couponDiscount - $walletDiscount);

        // ✅ CALCULAR IVA/TAX sobre el total base (después de descuentos)
        $ivaRate = (float) config('app.iva_rate', 21.0);
        $taxAmount = round($baseTotal * ($ivaRate / 100), 2);

        // ✅ CALCULAR TOTAL FINAL CON IMPUESTO
        $totalWithTax = $baseTotal + $taxAmount;

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $couponDiscount, // Solo discount de cupón para compatibilidad
            'wallet_discount' => $walletDiscount, // ✅ NUEVO: discount de wallet
            'tax_rate' => $ivaRate, // ✅ NUEVO: tax rate
            'tax_amount' => $taxAmount, // ✅ NUEVO: tax amount
            'total' => $totalWithTax, // Total con impuesto
            // ✅ AGREGADO: Campos numéricos para el WalletService
            'subtotal_numeric' => $subtotal,
            'total_numeric' => $totalWithTax,
            'base_total' => $baseTotal, // Total antes de impuesto (para referencia)
        ];
    }


    // App/Services/Front/CartService.php
    public function updateCart(string $cartId, array $data): array
    {
        $cartItem = Cart::find($cartId);

        if (!$cartItem) {
            return ['status' => false, 'message' => 'Cart item not found!'];
        }

        // Validar stock
        $stock = ProductsAttribute::productStock($cartItem->product_id, $cartItem->product_size);
        if ($data['qty'] > $stock) {
            return ['status' => false, 'message' => 'Required quantity is not available!'];
        }

        // **Asignar** la nueva cantidad (NO sumar)
        $cartItem->product_qty = (int) $data['qty'];
        $cartItem->save();

        return ['status' => true, 'message' => 'Cart updated successfully!'];
    }

    public function migrateGuestCartToUser(?string $guestSessionId, ?int $userId): void
    {
        // Validaciones más flexibles
        if (empty($guestSessionId)) {
            Log::warning('Guest session ID is empty for cart migration');
            return;
        }

        if (empty($userId)) {
            Log::warning('User ID is empty for cart migration');
            return;
        }

        // Verificar que el usuario existe
        if (!\App\Models\User::where('id', $userId)->exists()) {
            Log::warning("User with ID {$userId} does not exist for cart migration");
            return;
        }

        $guestCartItems = \App\Models\Cart::where('session_id', $guestSessionId)->get();

        if ($guestCartItems->isEmpty()) {
            Log::info('No guest cart items found for migration');
            return;
        }

        try {
            DB::transaction(function () use ($guestCartItems, $userId, $guestSessionId) {
                foreach ($guestCartItems as $guestItem) {
                    // Buscar item existente en el carrito del usuario
                    $existingUserItem = \App\Models\Cart::where('user_id', $userId)
                        ->where('product_id', $guestItem->product_id)
                        ->where('product_size', $guestItem->product_size)
                        ->first();

                    if ($existingUserItem) {
                        // Combinar cantidades
                        $existingUserItem->update([
                            'product_qty' => $existingUserItem->product_qty + $guestItem->product_qty
                        ]);

                        // Eliminar el item del carrito de invitado
                        $guestItem->delete();
                    } else {
                        // Migrar el item al usuario
                        $guestItem->update([
                            'user_id' => $userId,
                            'session_id' => null,
                        ]);
                    }
                }

                Log::info("Successfully migrated {$guestCartItems->count()} cart items from session {$guestSessionId} to user {$userId}");
            });
        } catch (\Exception $e) {
            Log::error("Failed to migrate cart from session {$guestSessionId} to user {$userId}: " . $e->getMessage());
            throw $e; // Re-lanzar para manejo superior si es necesario
        }
    }
    public function clearCart(): void
    {
        $user = Auth::user();

        if ($user) {
            // Si usas base de datos para el carrito
            \App\Models\Cart::where('user_id', $user->id)->delete();
        }

        // También limpiar la sesión del carrito si usas sesiones
        session()->forget('cart');
        session()->forget('cart_items');
    }
}
