<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ColumnPreference;
use App\Models\Coupon;
use App\Models\User;
use App\Services\Admin\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CouponController extends Controller
{
    protected $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('page', 'coupons');

        $result = $this->couponService->coupons();

        if ($result['status'] === 'error') {
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }

        $coupons = $result['coupons'];
        $couponsModule = $result['couponsModule'];

        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'coupons')->first();

        $couponsSavedOrder = $columnPrefs ? json_decode($columnPrefs->column_order, true) : null;
        $couponsHiddenCols = $columnPrefs ? json_decode($columnPrefs->hidden_columns, true) : [];

        return view('admin.coupons.index', compact('coupons', 'couponsModule', 'couponsSavedOrder', 'couponsHiddenCols'));
    }

    public function updateCouponStatus(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $status = $data['status'] === 'Active' ? 0 : 1;
            $coupon = Coupon::where('id', $data['coupon_id'])->update(['status' => $status]);
            return response()->json(['status' => $status, 'coupon_id' => $data['coupon_id']]);
        }

        return response()->json(['error' => 'Invalid request'], 400);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Add Coupon";
        $coupon = new Coupon;
        $coupon->categories = [];
        $coupon->brands = [];
        $coupon->users = [];
        $categories = Category::getCategories('Admin');

        $brands = Brand::orderBy('name')->pluck('name', 'id')->toArray();
        $users = User::select('email')->get()->toArray();
        $selCats = [];
        $selBrands = [];
        $selUsers = [];

        // Reuse the add/edit form view for "create" to avoid duplicating templates
        return view(
            'admin.coupons.add_edit_coupon',
            compact('title', 'coupon', 'categories', 'brands', 'users', 'selCats', 'selBrands', 'selUsers')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CouponRequest $request)
    {
        $data = $request->validated();
        $message = $this->couponService->addEditCoupon($data);
        return redirect()->route('coupons.index')->with('success_message', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Método para mostrar un cupón específico
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.show', compact('coupon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $title = "Edit Coupon";
        $coupon = Coupon::findOrFail($id);
        $coupon->categories = $coupon->categories ?
            (is_array($coupon->categories) ? $coupon->categories : json_decode($coupon->categories, true)) : [];
        $coupon->brands = $coupon->brands ?
            (is_array($coupon->brands) ? $coupon->brands : json_decode($coupon->brands, true)) : [];
        $coupon->users = $coupon->users ?
            (is_array($coupon->users) ? $coupon->users : json_decode($coupon->users, true)) : [];
        $categories = Category::getCategories('Admin');
        $brands = Brand::orderBy('name')->pluck('name', 'id')->toArray();
        $users = User::select('email')->get()->toArray();
        $selCats = $coupon->categories ?? [];
        $selBrands = $coupon->brands ?? [];
        $selUsers = $coupon->users ?? [];

        return view(
            'admin.coupons.add_edit_coupon', // Cambiado a 'form' para consistencia
            compact('title', 'coupon', 'categories', 'brands', 'users', 'selCats', 'selBrands', 'selUsers')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CouponRequest $request, $id)
    {
        $data = $request->validated();
        $data['id'] = $id;
        $message = $this->couponService->addEditCoupon($data);
        return redirect()->route('coupons.index')->with('success_message', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Coupon::where('id', $id)->delete();
        return redirect()->back()->with('success_message', 'Coupon deleted successfully!');
    }
}
