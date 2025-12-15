<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\CouponService;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    protected CouponService $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    public function apply(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);
        $resp = $this->couponService->applyCoupon($request->input('coupon_code'));
        return response()->json($resp, $resp['status'] ? 200 : 422);
    }

    public function remove(Request $request)
    {
        $resp = $this->couponService->removeCoupon();
        return response()->json($resp, $resp['status'] ? 200 : 422);
    }
}