<?php
namespace App\Services\Admin;
use App\Models\Category;
use App\Models\AdminsRole;
use App\Traits\CheckPermissions;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd;
use Intervention\Image\Drivers\Gd\Driver;

class CategoryService
{
    use CheckPermissions;
    /**
     * Get all categories with their parent categories.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */

public function categories()
{
    $categories = Category::with('parentcategory')->get();
    $admin = Auth::guard('admin')->user();
    $status = "success";
    $message = "";
    $categoriesModule = [];

    if ($admin->role == "admin") {
        // Admin tiene acceso completo
        $categoriesModule = [
            'view_access' => 1,
            'edit_access' => 1,
            'full_access' => 1
        ];
    } else {
        // Para subadmins, verificamos los permisos específicos
        $role = AdminsRole::where([
            'subadmin_id' => $admin->id,
            'module' => 'categories',
        ])->first();

        if (!$role) {
            // No tiene ningún permiso para este módulo
            $status = "error";
            $message = 'No tienes permisos para acceder a este módulo.';
            $categoriesModule = [
                'view_access' => 0,
                'edit_access' => 0,
                'full_access' => 0
            ];
        } else {
            // Tiene permisos, asignamos los que correspondan
            $categoriesModule = [
                'view_access' => $role->view_access,
                'edit_access' => $role->edit_access,
                'full_access' => $role->full_access
            ];
            
            // Verificar al menos el permiso de vista
            if (!$role->view_access) {
                $status = "error";
                $message = 'No tienes permiso para ver categorías.';
            }
        }
    }

    return [
        'categories' => $categories,
        'categoriesModule' => $categoriesModule,
        'status' => $status,
        'message' => $message,
    ];
}
public function addEditCategory($request)
{
    $this->checkCategoryPermissions('edit_access');
    $admin = Auth::guard('admin')->user();
    
    if ($admin->role != "admin") {
        $role = AdminsRole::where([
            'subadmin_id' => $admin->id,
            'module' => 'categories',
        ])->first();
        
        if (!$role || !$role->edit_access) {
            return "No tienes permiso para editar categorías.";
        }
    }
    $data = $request->all();
    if (isset($data['id']) && $data['id'] != "") {
        // Edit category
        $category = Category::find($data['id']);
        $message = "Category updated successfully.";
    } else {
        // Add category
        $category = new Category();
        $message = "Category added successfully.";
    }

    // Upload category Image
    if ($request->hasFile('image')) {
        $image_tmp = $request->file('image');
        if ($image_tmp->isValid()) {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($image_tmp);
            $extension = $image_tmp->getClientOriginalExtension();
            $imageName = rand(111, 99999) . '.' . $extension;
            $image_path = 'front/images/categories/' . $imageName;
            $image->save($image_path);
            $category->image = $imageName;
        }
    }

    // Upload Size Chart
    if ($request->hasFile('size_chart')) {
        $sizechart_tmp = $request->file('size_chart');
        if ($sizechart_tmp->isValid()) {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($sizechart_tmp);
            $sizechart_extension = $sizechart_tmp->getClientOriginalExtension();
            $sizechartimageName = rand(111, 99999) . '.' . $sizechart_extension;
            $sizechart_image_path = 'front/images/sizecharts/' . $sizechartimageName; // Unifica el nombre de la carpeta
            $image->save($sizechart_image_path);
            $category->size_chart = $sizechartimageName;
        }
    }

    // Format name and URL
    $data['name'] = str_replace("_", " ", ucwords(strtolower($data['name'] ?? '')));
    $data['url'] = str_replace(" ", "_", strtolower($data['url'] ?? ''));

    $category->category_level = $data['category_level'];
    $category->name = $data['name'];
    $category->url = $data['url'];
    $category->discount = $data['discount'] ?? 0;
    $category->description = $data['description'] ?? '';
    $category->meta_title = $data['meta_title'] ?? '';
    $category->meta_description = $data['meta_description'] ?? '';
    $category->meta_keywords = $data['meta_keywords'] ?? '';
    $category->parent_id = $data['parent_id'] ?? null; // Si usas categoría padre

    // Menu status
    $category->menu_status = !empty($data['menu_status']) ? 1 : 0;
    $category->status = 1;
    $category->save();

    return $message;
}
 public function updateCategoryStatus($data)
    {
        $status = ($data['status'] == 'Active') ? 0 : 1;
        Category::where('id', $data['category_id'])->update(['status' => $status]);
        return $status;
    }

    public function deleteCategory($id){
        $admin = Auth::guard('admin')->user();
        
        if ($admin->role != "admin") {
            $role = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories',
            ])->first();
            
            if (!$role || !$role->full_access) {
                return ['message' => 'No tienes permiso para eliminar categorías.'];
            }
        }
        Category::where('id', $id)->delete();
        $message = "Category deleted successfully.";
        return ['message' => $message];
        
    }
    public function deleteCategoryImage($categoryId){
        $categoryImage = Category::where('id', $categoryId)->value('image');
        if($categoryImage){
            $category_image_path = 'admin/images/categories/' . $categoryImage;
            if(file_exists(public_path($category_image_path))){
                unlink(public_path($category_image_path));
            }
            Category::where('id', $categoryId)->update(['image' => null]);
            return['status' => true, 'message' => 'Category Image deleted successfully'];
    }
    return['status' => false, 'message' => 'Category Image not found'];
}
    public function deleteSizeChartImage($categoryId){
        $sizechartImage = Category::where('id', $categoryId)->value('size_chart');
        if($sizechartImage){
            $sizechart_image_path = 'admin/images/sizecharts/' . $sizechartImage;
            if(file_exists(public_path($sizechart_image_path))){
                unlink(public_path($sizechart_image_path));
            }
            Category::where('id', $categoryId)->update(['size_chart' => null]);
            return['status' => true, 'message' => 'Category Size Chart Image deleted successfully'];
    }
    return['status' => false, 'message' => 'Category Size Chart Image not found'];
}
}