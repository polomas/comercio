<?php

namespace App\Services\Admin;

use App\Models\AdminsRole;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class CouponService
{
    public function addEditCoupon(array $data): string
    {
        $store = [
            'coupon_option' => $data['coupon_option'] ?? 'Automatic',
            'coupon_code' => $data['coupon_code'] ?? strtoupper(substr(md5(uniqid()), 0, 8)),
            'categories' => !empty($data['categories']) ? json_encode(array_values($data['categories'])) : null,
            'brands' => !empty($data['brands']) ? json_encode(array_values($data['brands'])) : null,
            'users' => !empty($data['users']) ? json_encode(array_values($data['users'])) : null,
            'coupon_type' => $data['coupon_type'] ?? 'Multiple',
            'amount_type' => strtolower($data['amount_type'] ?? 'fixed'),
            'amount' => $data['amount'] ?? 0,
            'min_qty' => $data['min_qty'] ?? null,
            'max_qty' => $data['max_qty'] ?? null,
            'min_cart_value' => $data['min_cart_value'] ?? null,
            'max_cart_value' => $data['max_cart_value'] ?? null,
            'usage_limit_per_user' => $data['usage_limit_per_user'] ?? 0,
            'total_usage_limit' => $data['total_usage_limit'] ?? 0,
            'max_discount_amount' => $data['max_discount'] ?? null,
            'expiry_date' => $data['expiry_date'] ?? null,
            'visible' => $data['visible'] ? (int)$data['visible'] : 0,
            'status' => $data['status'] ? (int)$data['status'] : 0,
        ];

        if (!empty($data['id'])) {
            $coupon = Coupon::findOrFail($data['id']);
            $coupon->fill($store);
            $coupon->save();
            return 'Coupon updated successfully!';
        } else {
            $coupon = Coupon::create($store);
            return 'Coupon added successfully!';
        }
    }

    public function coupons()
    {
        $admin = auth()->guard('admin')->user();
        $coupons = Coupon::orderBy('id', 'desc')->get();

        $couponsModuleCount = AdminsRole::where(['subadmin_id' => $admin->id, 'module' => 'coupons'])->count();

        if ($admin->role == 'admin') {
            $couponsModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];
        } elseif ($couponsModuleCount == 0) {
            return [
                'status' => 'error',
                'message' => 'This feature is restricted for you!'
            ];
        } else {
            $couponsModule = AdminsRole::where(['subadmin_id' => $admin->id, 'module' => 'coupons'])->first()->toArray();
        }

        return [
            'status' => 'success',
            'coupons' => $coupons,
            'couponsModule' => $couponsModule
        ];
    }
}
