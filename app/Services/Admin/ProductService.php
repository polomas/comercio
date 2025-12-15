<?php

namespace App\Services\Admin;

use App\Http\Middleware\Admin;
use App\Models\Product;
use App\Models\AdminsRole;
use App\Models\Category;
use App\Models\ProductsAttribute;
use App\Models\ProductsCategory;
use App\Models\ProductsImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductService
{
    public function products()
    {
        $products = Product::with('category')->get();

        $productsModuleCount = AdminsRole::where([
            'subadmin_id' => Auth::guard('admin')->user()->id,
            'module' => 'products'
        ])->count();
        $status = 'success';
        $message = "";
        $productsModule = [];
        if (Auth::guard('admin')->user()->role == 'admin') {
            $productsModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1,
            ];
        } elseif ($productsModuleCount == 0) {
            $status = 'error';
            $message = "This feature is restricted for you";
        } else {
            $productsModule = AdminsRole::where([
                'subadmin_id' => Auth::guard('admin')->user()->id,
                'module' => 'products'
            ])->first()->toArray();
        }
        return [
            "products" => $products,
            "productsModule" => $productsModule,
            "status" => $status,
            "message" => $message
        ];
    }
    public function updateProductStatus($data)
    {
        $status = ($data['status'] == 'Active') ? 0 : 1;
        Product::where('id', $data['product_id'])->update(['status' => $status]);
        return $status;
    }
    public function deleteProduct($id)
    {
        Product::where('id', $id)->delete();
        $message = "Product has been deleted successfully";
        return ['message' => $message];
    }

    public function addEditProduct($request)
    {
        $data = $request->all();
        if (isset($data['id']) && $data['id'] != "") {
            $product = Product::find($data['id']);
            $message = "Product has been updated successfully";
        } else {
            $product = new Product;
            $message = "Product has been added successfully";
        }
        $product->admin_id = Auth::guard('admin')->user()->id;
        $product->admin_role = Auth::guard('admin')->user()->role;
        $product->category_id = $data['category_id'];
        $product->brand_id = $data['brand_id'];
        $product->product_name = $data['product_name'];
        $product->product_code = $data['product_code'];
        $product->product_color = $data['product_color'];
        $product->family_color = $data['family_color'];
        $product->group_code = $data['group_code'];
        $product->product_weight = $data['product_weight'] ?? 0;
        $product->product_price = $data['product_price'];
        $product->product_gst = $data['product_gst'] ?? 0;
        $product->product_discount = $data['product_discount'] ?? 0;
        $product->is_featured = $data['is_featured'] ?? 'No';
        $product->sort = $data['sort'] ?? 0;

        // Calculate discount & final price
        if (!empty($data['product_discount']) && $data['product_discount'] > 0) {
            $product->discount_aplied_on = 'product';
            $product->product_discount_amount = ($data['product_price'] * $data['product_discount']) / 100;
        } else {
            $getCategoryDiscount = Category::select('discount')->where('id', $data['category_id'])->first();
            if ($getCategoryDiscount && $getCategoryDiscount->discount > 0) {
                $product->discount_aplied_on = 'category';
                $product->product_discount = $getCategoryDiscount->discount;
                $product->product_discount_amount = ($data['product_price'] * $getCategoryDiscount->discount) / 100;
            } else {
                $product->discount_aplied_on = '';
                $product->product_discount_amount = 0;
            }
        }
        $product->final_price = $data['product_price'] - $product->product_discount_amount;

        // Options fields
        $product->description = $data['description'] ?? '';
        $product->wash_care = $data['wash_care'] ?? '';
        $product->search_keywords = $data['search_keywords'] ?? '';
        $product->meta_title = $data['meta_title'] ?? '';
        $product->meta_keywords = $data['meta_keywords'] ??
            $product->meta_description = $data['meta_description'] ?? '';
        $product->status = 1;
        // Upload main image
        if (!empty($data['main_image_hidden'])) {
            $sourcePath = public_path('temp/' . $data['main_image_hidden']);
            $destinationPath = public_path('front/images/products/' . $data['main_image_hidden']);
            if (!file_exists($sourcePath)) {
                @copy($sourcePath, $destinationPath);
                @unlink($sourcePath);
            }
            $product->main_image = $data['main_image_hidden'];
        }
        // Upload product video
        if (!empty($data['product_video_hidden'])) {
            $sourcePath = public_path('temp/' . $data['product_video_hidden']);
            $destinationPath = public_path('front/videos/products/' . $data['product_video_hidden']);
            if (!file_exists($sourcePath)) {
                @copy($sourcePath, $destinationPath);
                @unlink($sourcePath);
            }
            $product->product_video = $data['product_video_hidden'];
        }
        $product->main_image = $request->main_image ?? $product->main_image;
        $product->product_video = $request->product_video ?? $product->product_video;
        $product->product_url = $product->product_url ?? null;
        $product->save();


        //--- Gerenate product URL only if create mode ---
        if ($product->wasRecentlyCreated) {
            $slug = Str::slug($data['product_name']);
            $product->product_url = $slug . '-' . $product->id;
            $product->save();
        } else {
            if (!empty($data['product_url'])) {
                $product->product_url = Str::slug($data['product_url']);
                $product->save();
            }
        }

        // Sync other categories
        if (!empty($data['other_categories']) && is_array($data['other_categories'])) {
            // Clear old records
            ProductsCategory::where('product_id', $product->id)->delete();
            foreach ($data['other_categories'] as $catId) {
                ProductsCategory::create([
                    'product_id' => $product->id,
                    'category_id' => $catId
                ]);
            }
        }

        // sync filter values for this product
        if (!empty($data['filter_values']) && is_array($data['filter_values'])) {
            $values = array_values(array_filter($data['filter_values']));
            $product->filterValues()->sync($values);
        } else {
            $product->filterValues()->detach();
        }

        // Upload Images Alternas
        if (!empty($data['product_images'])) {
            $imagesFiles = is_array($data['product_images'])
                ? $data['product_images']
                : explode(',', $data['product_images']);
            // remove any empty values
            $imagesFiles = array_filter($imagesFiles);
            foreach ($imagesFiles as $index => $filename) {
                $sourcePath = public_path('temp/' . $filename);
                $destinationPath = public_path('front/images/products/' . $filename);
                if (file_exists($sourcePath)) {
                    @copy($sourcePath, $destinationPath);
                    @unlink($sourcePath);
                }
                ProductsImage::create([
                    'product_id' => $product->id,
                    'image' => $filename,
                    'sort' => $index,
                    'status' => 1
                ]);
            }
        }

        // Add Products Attribute
        $total_stock = 0;
        foreach ($data['sku'] as $key => $value) {
            if (!empty($value) && !empty($data['size'][$key]) && !empty($data['price'][$key])) {
                // SKU already exists check
                $attrCountSKU = ProductsAttribute::where('sku', $value)->count();
                if ($attrCountSKU > 0) {
                    $message = "SKU already exists. Please use a different SKU.";
                    dd($request->all());
                    return redirect()->back()->with('success_message', $message);
                }
                // Size already exists check
                $attrCountSize = ProductsAttribute::where([
                    'product_id' => $product->id,
                    'size' => $data['size'][$key]
                ])->count();
                if ($attrCountSize > 0) {
                    $message = "Size already exists. Please use a different size.";
                    dd($request->all());
                    return redirect()->back()->with('success_message', $message);
                }
                if (empty($data['stock'][$key])) {
                    $data['stock'][$key] = 0;
                }
                $attribute = new ProductsAttribute;
                $attribute->product_id = $product->id;
                $attribute->sku = $value;
                $attribute->size = $data['size'][$key];
                $attribute->price = $data['price'][$key];
                if (!empty($data['stock'][$key])) {
                    $attribute->stock = $data['stock'][$key];
                }
                $attribute->sort = $data['sort'][$key];
                $attribute->status = 1;
                $attribute->save();
                $total_stock = $total_stock + $data['stock'][$key];
            }
        }

        // Eddit Product Attribute
        if (isset($data['id']) && $data['id'] != "" && isset($data['attrId'])) {
            foreach ($data['attrId'] as $key => $attr) {
                if (!empty($attr)) {
                    $update_attr = [
                        'price' => $data['update_price'][$key],
                        'stock' => $data['update_stock'][$key],
                        'sort' => $data['update_sort'][$key],
                    ];
                    ProductsAttribute::where(['id' => $data['attrId'][$key]])->update($update_attr);
                }
            }
        }
        // Update Stock on edit product
        if (isset($data['attrId'])) {
            foreach ($data['attrId'] as $attrKeyId => $attrIdDetails) {
                $proAttrUpdate = ProductsAttribute::find($attrIdDetails);
                $proAttrUpdate->stock = $data['update_stock'][$attrKeyId];
                $total_stock = $total_stock + $data['update_stock'][$attrKeyId];
            }
        }
        Product::where('id', $product->id)->update(['stock' => $total_stock]);

        return $message;
    }

    public function updateAttributeStatus($data)
    {
        $status = ($data['status'] == "Active") ? 0 : 1;
        ProductsAttribute::where('id', $data['attribute_id'])->update(['status' => $status]);
        return $status;
    }

    public function handleImageUpload($file)
    {
        $imageName = time() . '.' . rand(1111, 9999) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('front/images/products'), $imageName);
        return $imageName;
    }
    public function handleVideoUpload($file)
    {
        $videoName = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('front/videos/products'), $videoName);
        return $videoName;
    }

    public function deleteProductMainImage($id)
    {
        // Usa find() en lugar de select() para obtener el modelo completo
        $product = Product::find($id);

        if (!$product) {
            throw new \Exception("Product not found.");
        }

        // Verifica si main_image existe y no está vacío
        if (empty($product->main_image)) {
            throw new \Exception("No main image found for this product.");
        }

        // Construye rutas absolutas
        $image_path = public_path('front/images/products/' . $product->main_image);
        $thumbnail_path = public_path('front/images/products/thumbnails/' . $product->main_image);

        // Elimina la imagen principal si existe
        if (file_exists($image_path)) {
            if (!unlink($image_path)) {
                throw new \Exception("Could not delete main image file.");
            }
        }

        // Elimina el thumbnail si existe
        if (file_exists($thumbnail_path)) {
            if (!unlink($thumbnail_path)) {
                throw new \Exception("Could not delete thumbnail file.");
            }
        }

        // Actualiza la base de datos y refresca el modelo
        $product->main_image = null;
        if (!$product->save()) {
            throw new \Exception("Could not update product record.");
        }

        return "Product main image has been deleted successfully.";
    }
    public function deleteProductImage($id)
    {
        $product = ProductsImage::select('image')->where('id', $id)->first();
        if (!$product || !$product->image) {
            return "No main image found for this product.";
        }
        // Get prodcut image path
        $image_path = public_path('front/images/products/' . $product->image);
        // Delete product main image if exists
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        // Delete product main image from products table
        ProductsImage::where('id', $id)->delete();
        $message = "Product main image has been deleted successfully.";
        return $message;
    }
    public function deleteProductVideo($id)
    {
        //    Get Product video
        $productVideo = Product::select('product_video')->where('id', $id)->first();
        // Get product video path
        if (!$productVideo || !$productVideo->product_video) {
            $product_video_path = public_path('front/videos/products/' . $productVideo->product_video);


            // Delete product video if exists
            if (file_exists($product_video_path . $productVideo->product_video)) {
                unlink($product_video_path . $productVideo->product_video);
            }
            Product::where('id', $id)->update(['product_video' => '']);
            $message = "Product video has been deleted successfully.";
            return $message;
        }
    }
    public function deleteProductAttribute($id)
    {
        ProductsAttribute::where('id', $id)->delete();
        return "Product attribute has been deleted successfully.";
    }

    public function updateImageSorting(array $sortedImages): void
    {
        foreach ($sortedImages as $imageData) {
            if (isset($imageData['id']) && isset($imageData['sort'])) {
                ProductsImage::where('id', $imageData['id'])->update([
                    'sort' => $imageData['sort']
                ]);
            }
        }
    }

    public function deleteDropzoneImage(string $imageName): bool
    {
        $imagePath = public_path('front/images/products/' . $imageName);
        return file_exists($imagePath) ? unlink($imagePath) : false;
    }
    public function deleteDropzoneVideo(string $videoName): bool
    {
        $videoPath = public_path('front/videos/products/' . $videoName);
        return file_exists($videoPath) ? unlink($videoPath) : false;
    }
}
