<?php

namespace App\Services\Admin;
// use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\AdminsRole;
use Illuminate\Contracts\Session\Session;

class AdminService
{

    public function login($data)
    {
        $admin = Admin::where('email', $data['email'])->first();

        // Primero verificar si el admin existe
        if (!$admin) {
            return "email_not_found"; // Email no encontrado
        }

        // Luego verificar el estado
        if ($admin->status == 0) {
            return "inactive"; // Admin is inactive
        }

        if (Auth::guard('admin')->attempt(['email' => $data['email'], 'password' => $data['password'], 'status' => 1])) {
            if (!empty($data['remember'])) {
                setcookie("email", $data['email'], time() + 3600);
                setcookie("password", $data['password'], time() + 3600);
            } else {
                setcookie("email", "");
                setcookie("password", "");
            }
            return "success"; // Login successful
        } else {
            return "wrong_password"; // Contraseña incorrecta
        }
    }


    public function verifyPassword($data)
    {
        if (Hash::check($data['current_pwd'], Auth::guard('admin')->user()->password)) {
            return "true";
        } else {
            return "false";
        }
    }

    public function updatePassword($data)
    {
        // Check if the current password is correct
        if (Hash::check($data['current_pwd'], Auth::guard('admin')->user()->password)) {
            // Update the password
            if ($data['new_pwd'] == $data['confirm_pwd']) {
                Admin::where('email', Auth::guard('admin')->user()->email)
                    ->update(['password' => bcrypt($data['new_pwd'])]);
                $status = "success";
                $message = "Password has been updated successfully.";
            } else {
                $status = "error";
                $message = "New password and confirm password do not match.";
            }
        } else {
            $status = "error";
            $message = "Current password is incorrect.";
        }
        return [
            'status' => $status,
            'message' => $message
        ];
    }

    public function updateDetails($request)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($image_tmp);
                $extension = $image_tmp->getClientOriginalExtension();
                $imageName = rand(111, 99999) . '.' . $extension;
                $image_path = public_path('admin/images/photos/' . $imageName);
                $image->save($image_path);
            }
        } else if (!empty($data['current_image'])) {
            $imageName = $data['current_image'];
        } else {
            $imageName = '';
        }
        // Update admin details
        Admin::where('email', Auth::guard('admin')->user()->email)
            ->update([
                'name' => $data['name'],
                'mobile' => $data['mobile'],
                'image' => $imageName,
            ]);
    }
    public function deleteProfileImage($adminId)
    {
        $profileImage = Admin::where('id', $adminId)->value('image');
        $profile_image_path = 'admin/images/photos/' . $profileImage;
        if (file_exists(public_path($profile_image_path))) {
            unlink(public_path($profile_image_path));
        }
        Admin::where('id', $adminId)->update(['image' => null]);
        return [
            'status' => true,
            'message' => 'Profile image deleted successfully.'
        ];
        return [
            'status' => false,
            'message' => 'Profile image deletion failed.'
        ];
    }

    public function subadmins()
    {
        $subadmins = Admin::where('role', 'subadmin')->get();
        // dd($subadmins);
        return $subadmins;
    }
    public function updateSubadminStatus($data)
    {
        $status = ($data['status'] == 'Active') ? 0 : 1;
        Admin::where('id', $data['subadmin_id'])->update(['status' => $status]);
        return $status;
    }
    public function deleteSubadmin($id)
    {
        $result = Admin::where('id', $id)->delete();
        if ($result) {
            return [
                'status' => true,
                'message' => 'Subadmin deleted successfully.'
            ];
        } else {
            return [
                'status' => false,
                'message' => 'Subadmin deletion failed.'
            ];
        }
    }

    public function addEditSubadmin($request)
    {
        $data = $request->all();

        if (isset($data['id'])) {
            $subadmindata = Admin::find($data['id']);
            if (!$subadmindata) {
                return ['message' => 'Subadmin not found for update.'];
            }
            $message = 'Subadmin updated successfully.';
        } else {
            $subadmindata = new Admin;
            $message = 'Subadmin added successfully.';

            // Email solo al crear
            $subadmindata->email = $data['email'];
            $subadmindata->role = 'subadmin';
            $subadmindata->status = 1;
        }

        // Imagen
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($image_tmp);
                $extension = $image_tmp->getClientOriginalExtension();
                $imageName = rand(111, 99999) . '.' . $extension;
                $image_path = 'admin/images/photos/' . $imageName;
                $image->save(public_path($image_path));
            }
        } elseif (!empty($data['current_image'])) {
            $imageName = $data['current_image'];
        } else {
            $imageName = '';
        }

        $subadmindata->image = $imageName;
        $subadmindata->name = $data['name'];
        $subadmindata->mobile = $data['mobile'];

        // Contraseña solo si se está editando o creando con valor
        if (!empty($data['password'])) {
            $subadmindata->password = bcrypt($data['password']);
        } elseif (empty($data['id'])) {
            // Si se crea y no se pone contraseña, asigna una por defecto
            $subadmindata->password = bcrypt('default123');
        }

        $subadmindata->save();

        return ['message' => $message];
    }

    public function updateRole($request)
    {
        $data = $request->all();

        AdminsRole::where('subadmin_id', $data['subadmin_id'])->delete();
        foreach ($data as $key => $value) {
            if (!is_array($value)) continue;
            $view = isset($value['view']) ? $value['view'] : 0;
            $edit = isset($value['edit']) ? $value['edit'] : 0;
            $full = isset($value['full']) ? $value['full'] : 0;
            AdminsRole::insert([
                'subadmin_id' => $data['subadmin_id'],
                'module' => $key,
                'view_access' => $view,
                'edit_access' => $edit,
                'full_access' => $full,
            ]);
        }
        return ['message' => 'Subadmin Roles updated successfully!'];
    }
}
