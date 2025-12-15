<?php
namespace App\Traits;
use App\Models\AdminsRole;
use Illuminate\Support\Facades\Auth;

trait CheckPermissions
{
    protected function checkCategoryPermissions($requiredPermission)
    {
        $admin = Auth::guard('admin')->user();
        
        if ($admin->role == "admin") {
            return true;
        }
        
        $role = AdminsRole::where([
            'subadmin_id' => $admin->id,
            'module' => 'categories',
        ])->first();
        
        if (!$role || !$role->$requiredPermission) {
            throw new \Exception("No tienes permiso para realizar esta acción.");
        }
        
        return true;
    }
}