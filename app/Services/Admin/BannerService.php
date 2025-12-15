<?php
namespace App\Services\Admin;
use App\Models\AdminsRole;
use App\Models\Banner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BannerService
{
    public function banners()
    {
        $admin = Auth::guard('admin')->user();
        $banners = Banner::orderBy('sort', 'asc')->get();
        
        $bannersModule = [
            'view_access' => 0,
            'edit_access' => 0,
            'full_access' => 0
        ];

        if ($admin->role == "admin") {
            $bannersModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];
            
            return [
                'status' => 'success',
                'banners' => $banners,
                'bannersModule' => $bannersModule
            ];
        } else {
            $role = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'banners'
            ])->first();

            if (!$role) {
                return [
                    'status' => 'error',
                    'message' => 'This feature is restricted for you!'
                ];
            }

            $bannersModule = [
                'view_access' => $role->view_access,
                'edit_access' => $role->edit_access,
                'full_access' => $role->full_access
            ];

            if (!$role->view_access) {
                return [
                    'status' => 'error',
                    'message' => 'This feature is restricted for you!'
                ];
            }

            return [
                'status' => 'success',
                'banners' => $banners,
                'bannersModule' => $bannersModule
            ];
        }
    }

  public function updateBannerStatus($data)
{
    $newStatus = ($data['status'] == 'Active') ? 0 : 1;
    
    Banner::where('id', $data['banner_id'])->update(['status' => $newStatus]);
    
    return $newStatus;
}



public function deleteBanner($id)
{
    $banner = Banner::findOrFail($id);
    $bannerImagePath = public_path('front/images/banners/'.$banner->image);
    
    if (File::exists($bannerImagePath)) {
        File::delete($bannerImagePath);
    }
    
    $banner->delete();
    
    return [
        'status' => 'success',
        'message' => 'Banner deleted successfully!'
    ];
}

 public function addEditBanner($request)
{
    $data = $request->all();
    
    $banner = isset($data['id']) ? Banner::find($data['id']) : new Banner();

    $banner->type = $data['type'];
    $banner->link = $data['link'];
    $banner->title = $data['title'];
    $banner->alt = $data['alt'];
    $banner->sort = $data['sort'] ?? 0;
    $banner->status = $data['status'] ?? 1;
    // $banner->save();
    // Handle image upload
    if ($request->hasFile('image')) {
        $path = 'front/images/banners/';
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
        // Delete old image if editing
        if (!empty($banner->image) && File::exists(public_path($path . $banner->image))) {
            File::delete(public_path($path . $banner->image));
        }
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalName();
        $image->move(public_path($path), $imageName);
        $banner->image = $imageName;
    }

    $banner->save();
    return isset($data['id']) ? 'Banner updated successfully!' : 'Banner added successfully!';
        

}
    
// public function addEditBanner($request, $id = null)
// {
//     $data = $request->all();
    
//     if ($id) {
//         $banner = Banner::findOrFail($id);
//         $message = "Banner updated successfully!";
//     } else {
//         $banner = new Banner();
//         $message = "Banner added successfully!";
//     }

//     // Upload image
//     if ($request->hasFile('image')) {
//         $image_tmp = $request->file('image');
//         if ($image_tmp->isValid()) {
//             // Delete old image if exists
//             if ($id && !empty($banner->image)) {
//                 $oldImagePath = public_path('front/images/banners/'.$banner->image);
//                 if (File::exists($oldImagePath)) {
//                     File::delete($oldImagePath);
//                 }
//             }
            
//             $image_name = time().'.'.$image_tmp->getClientOriginalExtension();
//             $image_tmp->move(public_path('front/images/banners'), $image_name);
//             $banner->image = $image_name;
//         }
//     }

//     $banner->type = $data['type'];
//     $banner->link = $data['link'];
//     $banner->title = $data['title'];
//     $banner->alt = $data['alt'];
//     $banner->sort = $data['sort'] ?? 0;
//     $banner->status = 1;
//     $banner->save();

//     return $message;
// }
}