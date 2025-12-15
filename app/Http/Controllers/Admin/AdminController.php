<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminsRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\PasswordRequest;
use App\Http\Requests\Admin\DetailRequest;
use App\Http\Requests\Admin\SubadminRequest;
use App\Models\ColumnPreference;
use App\Services\Admin\AdminService;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    protected $adminService;
    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }
    /**k
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('page', 'dashboard');

        // Obtener datos usando tus servicios y modelos
        $categoryService = new \App\Services\Admin\CategoryService();
        $categoriesData = $categoryService->categories();

        // Calcular estadísticas de inventario
        $lowStockCount = \App\Models\Product::where('stock_status', 'low_stock')->count();
        $outOfStockCount = \App\Models\Product::where('stock_status', 'out_of_stock')->count();

        return view('admin.dashboard', [
            'counts' => [
                'categories' => [
                    'total' => $categoriesData['categories']->count(),
                    'route' => 'categories.index',
                    'icon' => 'fas fa-tags',
                    'color' => 'primary'
                ],
                'products' => [
                    'total' => \App\Models\Product::count(),
                    'route' => 'products.index',
                    'icon' => 'fas fa-boxes',
                    'color' => 'success'
                ],
                'brands' => [
                    'total' => \App\Models\Brand::count(),
                    'route' => 'brands.index',
                    'icon' => 'fas fa-copyright',
                    'color' => 'warning'
                ],
                'users' => [
                    'total' => \App\Models\User::count(),
                    'route' => 'users.index',
                    'icon' => 'fas fa-users',
                    'color' => 'danger'
                ],
                'inventory' => [
                    'total' => $lowStockCount,
                    'route' => 'admin.inventory.index',
                    'icon' => 'fas fa-boxes',
                    'color' => 'info',
                    'subtitle' => 'Low Stock Items',
                    'out_of_stock' => $outOfStockCount
                ]
            ],
            'categoriesData' => $categoriesData // Por si necesitas otros datos de categorías
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.login');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoginRequest $request)
    {
        $data = $request->all();
        $loginStatus = $this->adminService->login($data);

        switch ($loginStatus) {
            case "success":
                return redirect()->route('dashboard.index');
            case "inactive":
                return redirect()->back()->with(['error_message' => 'Your account is inactive. Please contact support.']);
            case "email_not_found":
                return redirect()->back()->with(['error_message' => 'Email not found.']);
            case "wrong_password":
                return redirect()->back()->with(['error_message' => 'Incorrect password.']);
            default:
                return redirect()->back()->with(['error_message' => 'Invalid email or password']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        Session::put('page', 'update-password');
        return view('admin.update_password');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with(['success_message' => 'You have been logged out successfully']);
    }
    public function verifyPassword(Request $request)
    {
        $data = $request->all();
        return $this->adminService->verifyPassword($data);
    }

    public function updatePasswordRequest(PasswordRequest $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->input();
            $pwdStatus = $this->adminService->updatePassword($data);
            if ($pwdStatus['status'] == "success") {
                return redirect()->back()->with(['success_message' => $pwdStatus['message']]);
            } else {
                return redirect()->back()->with(['error_message' => $pwdStatus['message']]);
            }
        }
    }

    public function editDetails()
    {
        Session::put('page', 'update-details');
        return view('admin.update_details');
    }
    public function updateDetails(DetailRequest $request)
    {
        Session::put('page', 'update-details');
        if ($request->isMethod('post')) {
            $this->adminService->updateDetails($request);
            return redirect()->back()->with('success_message', 'Details updated successfully!');
        }
    }

    public function deleteProfileImage(Request $request)
    {
        $data = $request->all();
        return $this->adminService->deleteProfileImage($data);
    }
    public function subadmins()
    {
        Session::put('page', 'subadmins');
        $subadmins = $this->adminService->subadmins();
        //   dd($subadmins);
        return view('admin.subadmins.subadmins')->with(compact('subadmins'));
    }

    public function updateSubadminStatus(Request $request)
    {
        $data = $request->all();
        $status = $this->adminService->updateSubadminStatus($data);
        return response()->json(['status' => $status, 'subadmin_id' => $data['subadmin_id']]);
    }
    public function deleteSubadmin($id)
    {
        $result = $this->adminService->deleteSubadmin($id);
        return redirect()->back()->with('success_message', $result['message']);
    }

    public function addEditSubadmin($id = null)
    {
        if ($id == "") {
            $title = "Add Subadmin";
            $subadmindata = array();
            $message = "Subadmin added successfully!";
        } else {
            $title = "Edit Subadmin";
            $subadmindata = Admin::find($id);
            $message = "Subadmin updated successfully!";
        }
        return view('admin.subadmins.add_edit_subadmin')->with(compact('title', 'subadmindata'));
    }
    public function addEditSubadminRequest(SubadminRequest $request)
    {
        if ($request->isMethod('post')) {
            $result = $this->adminService->addEditSubadmin($request);

            if (isset($result['message'])) {
                return redirect('admin/subadmins')->with('success_message', $result['message']);
            } else {
                return redirect()->back()->with('error_message', 'Something went wrong');
            }
        }
    }
    public function updateRole($id)
    {
        $subadminRoles = AdminsRole::where('subadmin_id', $id)->get()->toArray();
        $subadminDetails = Admin::where('id', $id)->first()->toArray();
        $modules = ['categories', 'products', 'orders',  'users', 'subscribers', 'filters', 'filters_values'];
        $title = "Update" . $subadminDetails['name'] . "Subadmin Roles/Permissions";
        return view('admin.subadmins.update_roles')->with(compact('title', 'id', 'subadminRoles', 'modules'));
    }
    public function updateRoleRequest(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $service = new AdminService();
            $result = $service->updateRole($request);
            return redirect()->back()->with('success_message', $result['message']);
        }
    }
    public function saveColumnOrder(Request $request)
    {
        $userId = Auth::guard('admin')->id();
        $tableName = $request->table_key;

        if (!$tableName) {
            return response()->json(['status' => 'error', 'message' => 'Table Key is required'], 400);
        }

        ColumnPreference::updateOrCreate(
            ['admin_id' => $userId, 'table_name' => $tableName],
            ['column_order' => json_encode($request->column_order)]  // <- Sin json_decode
        );

        return response()->json(['status' => 'success']);
    }

    public function saveColumnVisibility(Request $request)
    {
        $userId = Auth::guard('admin')->id();
        $tableName = $request->table_key;
        if (!$tableName) {
            return response()->json(['status' => 'error', 'message' => 'Table Key is required'], 400);
        }
        ColumnPreference::updateOrCreate(
            ['admin_id' => $userId, 'table_name' => $tableName],
            ['column_order' => json_encode($request->column_order), 'hidden_columns' => json_encode($request->hidden_columns)]  // <- Sin json_decode
        );
        return response()->json(['status' => 'success']);
    }
}
