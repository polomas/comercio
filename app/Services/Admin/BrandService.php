<?php

namespace App\Services\Admin;

use App\Models\Brand;
use App\Models\AdminsRole;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Laravel\Facades\Image;

class BrandService
{
    public function brands()
    {
        $brands = Brand::get();
        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $brandsModule = [];

        // Admin has full access
        if($admin->role == "admin"){
            $brandsModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];

        }else {
            $brandsModuleCount = AdminsRole::where([
                'subadmin_id', $admin->id,
                'module' => 'brands'
                ])->count();
            if ($brandsModuleCount == 0) {
                $status = "error";
                $message = "This feature is restricted for you.";
            }else {
                $brandsModule = AdminsRole::where([
                    'subadmin_id',$admin->id,
                    'module' => 'brands'
                ])->first()->toArray();
            }
        }
        return [
            'brands' => $brands,
            'brandsModule' => $brandsModule,
            'status' => $status,
            'message' => $message,
            'data' => $brands,
        ];
    }

    public function updateBrandStatus($data)
    {
        $status = ($data['status'] == 1) ? 0 : 1;
        Brand::where('id', $data['brand_id'])->update(['status' => $status]);
        return $status;
    }

    public function deleteBrand($id)
    {
        Brand::where('id', $id)->delete();
        $message = "Brand has been deleted successfully.";
        return ['message' => $message];
    }

    public function addEditBrand($request)
    {
        $data = $request->all();
        if (isset($data['id']) && $data['id'] != "") {
            // Edit Brand
            $brand = Brand::find($data['id']);
            $message = "Brand has been updated successfully.";
        }else {
            // Add Brand
            $brand = new Brand;
            $message = "Brand has been added successfully.";
        }

        // Upload Brand Image
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($image_tmp);
                $extension = $image_tmp->getClientOriginalExtension();
                $imageName = rand(111, 99999) . '.' . $extension;
                $image_path = 'front/images/brands/' . $imageName;
                $image->save($image_path);
                $brand->image = $imageName;
            }
        }

        // Upload Brand Logo
        if ($request->hasFile('logo')) {
            $sizechart_tmp = $request->file('logo');
            if ($sizechart_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($sizechart_tmp);
                $sizechart_extension = $sizechart_tmp->getClientOriginalExtension();
                $sizechartimageName = rand(111, 99999) . '.' . $sizechart_extension;
                $sizechart_image_path = 'front/images/logos/' . $sizechartimageName;
                $image->save($sizechart_image_path);
                $brand->logo = $sizechartimageName;
            }
        }

        // Format name and Url
        $data['name'] = str_replace("-", " ", ucwords(strtolower($data['name'])));
        $data['url'] = str_replace(" ", "-", strtolower($data['url']));
        $brand->name = $data['name'];

        // Discount default
        if (empty($data['discount'])) {
            $data['discount'] = 0;
        }
        $brand->discount = $data['discount'];
        $brand->description = $data['description'];
        $brand->url = $data['url'];
        $brand->meta_title = $data['meta_title'];
        $brand->meta_description = $data['meta_description'];
        $brand->meta_keywords = $data['meta_keywords'];
        
        // Menu Status
        if (!empty($data['menu_status'])) {
            $brand->menu_status = 1;
        } else {
            $brand->menu_status = 0;
        }

        // Status default
        $brand->status = 1;

        $brand->save();

        return $message;
       
    }
    
}