<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\CartService;
use App\Services\Front\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected CartService $cartService,
    ) {}

    // POST /cart/apply-wallet
    public function apply(Request $request)
    {
        // ✅ CAMBIADO: Recibir wallet_amount en lugar de coupon_code
        $walletAmount = $request->input('wallet_amount');
        $resp = $this->walletService->applyWallet($this->cartService, $walletAmount);
        return response()->json($resp, $resp['status'] ? 200 : 422);
    }

    // POST cart/remove-wallet
    public function remove(Request $request)
    {
        $resp = $this->walletService->removeWallet($this->cartService);
        return response()->json($resp, 200);
    }

    // GET /wallet/balance
    public function getBalance()
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'balance' => 0,
                'formatted_balance' => '0.00'
            ]);
        }

        return response()->json(
            $this->walletService->getUserBalance(Auth::id())
        );
    }
}
