<?php

namespace App\Services\Front;

use App\Models\WalletCredit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;

class WalletService
{
    /**
     * Get user's active wallet balance
     */
    public function activeBalance(int $userId): float
    {
        return (float) WalletCredit::query()
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('expire_at')
                    ->orWhere('expire_at', '>=', now());
            })
            ->sum('amount');
    }

    /**
     * Apply wallet credit to cart - ACTUALIZADO para recibir wallet_amount
     */
    public function applyWallet(CartService $cartService, ?string $walletAmount = null): array // ✅ CORREGIDO: nullable parameter
    {
        if (!Auth::check()) {
            return $this->respond(false, 'Please login to use wallet');
        }

        $cart = $this->safeCart($cartService);
        $subtotal = (float) ($cart['subtotal_numeric'] ?? 0.0);
        $couponDisc = (float) ($cart['discount'] ?? 0.0);
        $remaining = max(0.0, round($subtotal - $couponDisc, 2));

        Log::info('Wallet apply check', [
            'user_id' => Auth::id(),
            'subtotal' => $subtotal,
            'coupon_discount' => $couponDisc,
            'remaining' => $remaining,
            'requested_wallet_amount' => $walletAmount // ✅ CORREGIDO: variable correcta
        ]);

        if ($remaining <= 0.0) {
            Session::forget('applied_wallet_amount');
            return $this->respond(false, 'Cart total is zero after coupon discount');
        }

        $balance = $this->activeBalance(Auth::id());

        if ($balance <= 0) {
            Session::forget('applied_wallet_amount');
            return $this->respond(false, 'No wallet balance available.');
        }

        // ✅ ACTUALIZADO: Parsear el monto del wallet (no más coupon_code)
        $requestedAmt = null;
        if (is_string($walletAmount)) { // ✅ CORREGIDO: variable correcta
            $walletAmount = trim($walletAmount);
            // Si está vacío, aplicar el máximo disponible
            if ($walletAmount === '') {
                $requestedAmt = $balance;
            }
            // Si es un número válido, usar ese monto
            elseif (preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $walletAmount)) {
                $requestedAmt = (float) $walletAmount;
            }
        }

        // Calcular monto a aplicar
        $apply = $requestedAmt !== null ? $requestedAmt : $balance;
        $apply = min($apply, $balance, $remaining);
        $apply = round(max(0.0, $apply), 2);

        if ($apply <= 0.0) {
            Session::forget('applied_wallet_amount');
            return $this->respond(false, 'Nothing to apply from wallet');
        }

        Session::put('applied_wallet_amount', $apply);

        Log::info('Wallet applied successfully', [
            'user_id' => Auth::id(),
            'balance' => $balance,
            'requested_amount' => $walletAmount, // ✅ CORREGIDO: variable correcta
            'applied_amount' => $apply,
            'remaining_cart' => $remaining
        ]);

        return $this->rebuild($cartService, true, 'Wallet applied successfully'); // ✅ CORREGIDO: parámetros correctos
    }

    /**
     * Remove wallet from cart
     */
    public function removeWallet(CartService $cartService): array // ✅ CORREGIDO: parámetro correcto
    {
        $removedAmount = $this->getAppliedAmount();
        Session::forget('applied_wallet_amount');

        Log::info('Wallet removed from cart', [
            'user_id' => Auth::id(),
            'removed_amount' => $removedAmount
        ]);

        return $this->rebuild($cartService, true, 'Wallet removed successfully'); // ✅ CORREGIDO: parámetros correctos
    }

    /**
     * Get current applied wallet amount
     */
    public function getAppliedAmount(): float
    {
        return (float) Session::get('applied_wallet_amount', 0);
    }

    /**
     * Safe cart retrieval with error handling
     */
    protected function safeCart(CartService $cartService): array // ✅ CORREGIDO: parámetro correcto
    {
        try {
            return $cartService->getCart();
        } catch (\Throwable $e) {
            Log::error('Error retrieving cart in WalletService: ' . $e->getMessage());
            return [
                'items' => [],
                'subtotal_numeric' => 0,
                'discount' => 0,
                'total_numeric' => 0,
                'wallet_discount' => 0
            ];
        }
    }

    /**
     * Rebuild cart response with HTML - MEJORADO para incluir wallet_discount
     */
    protected function rebuild(CartService $cartService, bool $status, string $message): array // ✅ CORREGIDO: parámetros correctos
    {
        try {
            $cart = $cartService->getCart();

            $itemsHtml = View::make('front.cart.ajax_cart_items', [
                'cartItems' => $cart['items'] ?? [],
            ])->render();

            $summaryHtml = View::make('front.cart.ajax_cart_summary', [
                'subtotal' => $cart['subtotal_numeric'] ?? 0,
                'discount' => $cart['discount'] ?? 0,
                'wallet_discount' => $cart['wallet_discount'] ?? 0,
                'total' => $cart['total_numeric'] ?? 0,
            ])->render();

            return [
                'status' => $status, // ✅ CORREGIDO: variable correcta
                'message' => $message, // ✅ CORREGIDO: variable correcta
                'items_html' => $itemsHtml,
                'summary_html' => $summaryHtml,
                'totalCartItems' => totalCartItems(),
                'applied_wallet_amount' => $this->getAppliedAmount(),
                'cart_data' => [ // ✅ NUEVO: Datos adicionales para debug
                    'subtotal' => $cart['subtotal_numeric'] ?? 0,
                    'coupon_discount' => $cart['discount'] ?? 0,
                    'wallet_discount' => $cart['wallet_discount'] ?? 0,
                    'final_total' => $cart['total_numeric'] ?? 0
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error rebuilding cart in WalletService: ' . $e->getMessage());

            return [
                'status' => false,
                'message' => 'Error updating cart display',
                'items_html' => '',
                'summary_html' => '',
                'totalCartItems' => 0,
                'applied_wallet_amount' => 0,
            ];
        }
    }

    /**
     * Simple response helper
     */
    protected function respond(bool $status, string $message): array // ✅ CORREGIDO: parámetros correctos
    {
        return [
            'status' => $status, // ✅ CORREGIDO: variable correcta
            'message' => $message, // ✅ CORREGIDO: variable correcta
        ];
    }

    /**
     * Get user balance for display
     */
    public function getUserBalance(int $userId): array // ✅ CORREGIDO: parámetro correcto
    {
        try {
            $balance = $this->activeBalance($userId); // ✅ CORREGIDO: variable correcta

            return [
                'status' => true,
                'balance' => $balance,
                'formatted_balance' => number_format($balance, 2)
            ];
        } catch (\Throwable $e) {
            Log::error('Error getting user wallet balance: ' . $e->getMessage());

            return [
                'status' => false,
                'balance' => 0,
                'formatted_balance' => '0.00',
                'message' => 'Error retrieving balance'
            ];
        }
    }

    /**
     * ✅ NUEVO: Validar si un string es un monto de wallet válido
     */
    public function isValidWalletAmount(string $amount): bool
    {
        return preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', trim($amount));
    }

    /**
     * ✅ NUEVO: Validar si un string es un código de cupón (no numérico)
     */
    public function isLikelyCouponCode(string $input): bool
    {
        $trimmed = trim($input);
        // Si contiene letras o es alfanumérico, probablemente es un cupón
        return preg_match('/[a-zA-Z]/', $trimmed) || !preg_match('/^[0-9.]+$/', $trimmed);
    }
}
