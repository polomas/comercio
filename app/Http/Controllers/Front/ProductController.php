<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\Front\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $url = Route::current()->uri();
        $category = Category::where('url', $url)->where('status', 1)->first();

        if (!$category) {
            abort(404);
        }

        $data = $this->productService->getCategoryListingData($url);

        if (request()->has('json')) {
            return response()->json([
                'view' => view('front.products.ajax_products_listing', $data)->render(),
                'pagination' => $data['categoryProducts']->appends(request()->query())->links('pagination::bootstrap-5')->render()
            ]);
        }

        return view('front.products.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function ajaxSearch(Request $request)
    {
        $query = trim($request->get('q'));
        if (strlen($query) < 3) {
            return '';
        }

        $products = $this->productService->searchProducts($query, 6);
        $algoliaResults = collect();
        $usedAlgolia = false;

        // Verificar si Algolia está configurado
        $isAlgoliaConfigured = config('scout.driver') === 'algolia'
            && !empty(env('ALGOLIA_APP_ID'))
            && !empty(env('ALGOLIA_SECRET'));

        // Buscar en Algolia si está configurado
        if ($isAlgoliaConfigured) {
            $algoliaResults = Product::search($query)->take(6)->get();
            if ($algoliaResults->isNotEmpty()) {
                $usedAlgolia = true;
            }
        }

        // Combinar resultados DB + Algolia evitando duplicados
        $allProducts = $products->merge($algoliaResults)->unique('id')->take(6);

        if ($allProducts->isEmpty()) {
            return '<div class="py-3 text-center text-muted" style="font-size:14px;">
                    No se encontraron resultados para "<strong>' . e($query) . '</strong>"
                </div>';
        }

        // Construir HTML
        $output = '';
        foreach ($allProducts as $product) {
            $image = (!empty($product->main_image) && file_exists(public_path('front/images/products/' . $product->main_image)))
                ? asset('front/images/products/' . $product->main_image)
                : ((!empty($product->product_images) && $product->product_images->isNotEmpty() && file_exists(public_path('front/images/products/' . $product->product_images->first()->image)))
                    ? asset('front/images/products/' . $product->product_images->first()->image)
                    : asset('front/images/products/no_image.jpg'));

            $output .= '
        <div class="search-result-item" style="padding:10px; border-bottom:1px solid #ccc; display:flex; align-items:center; max-width:600px; margin:0 auto;">
            <div style="flex:0 0 60px; margin-right:10px;">
                <a href="' . url('product/' . $product->id) . '">
                    <img src="' . $image . '" alt="' . e($product->product_name) . '" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                </a>
            </div>
            <div style="flex:1;">
                <h6 style="margin:0; font-size:14px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">' . e($product->product_name) . '</h6>
                <div style="display:flex; align-items:center; margin-top:3px;">
                    <span style="color:#007bff; font-weight:bold; margin-right:5px; font-size:14px;">$' . $product->product_price . '</span>';
            if ($product->product_discount > 0) {
                $output .= '<small style="color:#888; margin-left:5px;"><del>$' . $product->product_price . '</del></small>';
            }
            $output .= '</div>
            </div>
            <div style="flex:0 0 auto; margin-left:10px; text-align:right;">
                <a href="' . url('product/' . $product->id) . '" style="margin-right:5px; font-size:14px; text-decoration:none; border:1px solid #007bff; padding:2px 6px; border-radius:3px; color:#007bff;">👁️</a>
                <a href="javascript:void(0);" class="addToCartBtn" style="font-size:14px; text-decoration:none; border:1px solid #28a745; padding:2px 6px; border-radius:3px; color:#28a745;">🛒</a>
            </div>
        </div>';
        }

        // Mostrar logo de Algolia si se usaron resultados de Algolia
        if ($usedAlgolia) {
            $output .= '
<div style="text-align:right; padding:10px; background:#f9f9f9; border-top:1px solid #ccc; z-index:999;">
<a href="https://www.algolia.com" target="_blank" title="Search powered by Algolia">
    <img src="' . asset('front/images/algolia.png') . '" style="height:30px; width:auto; cursor:pointer;">
</a>
</div>';
        }

        return $output;
    }

    public function detail(string $product_url)
    {
        $product = $this->productService->getProductDetailByUrl($product_url);
        abort_unless($product, 404);

        $pricing = $this->productService->computeInitialPrice($product);
        return view('front.products.detail', compact('product', 'pricing'));
    }


    // $currentUrl = request()->path();
    // // Extrae el último segmento de la URL, que es el slug del producto
    // $productUrl = last(explode('/', $currentUrl));


    // // Si la búsqueda devuelve null, maneja el caso para mostrar un 404
    // if (!$product) {
    //     abort(404);
    // }

    // return view('front.products.detail', compact('product'));
    public function getProductPrice(Request $request)
    {
        if ($request->ajax()) {
            $data = \App\Models\Product::getAttributePrice($request->product_id, $request->size);
            return response()->json($data);
        }
        abort(404);
    }
}
// // Busca el producto usando el slug. Laravel hace la búsqueda por ti.
        // $product = Product::where('product_url', $product_url)
        //     ->where('status', 1)
        //     ->firstOrFail(); // firstOrFail() mostrará un 404 si no encuentra el producto

        // // Pasa el producto a la vista
        // // En tu controlador (ej. FrontProductController.php)
        // return view('front.products.detail', compact('product'));