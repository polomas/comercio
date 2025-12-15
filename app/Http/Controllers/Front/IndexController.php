<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\IndexService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IndexController extends Controller
{
    protected $indexService;

    public function __construct(IndexService $indexService)
    {
        $this->indexService = $indexService;
    }
    public function index()
{
    // Limpiar caché antes de obtener banners
    Cache::forget('home_page_banners');
    $featured = $this->indexService->featuredProducts();
    $newArrival = $this->indexService->newArrivalProducts();
    $banners = $this->indexService->getHomePageBanners();
    $categories = $this->indexService->homeCategories();
    return view('front.index')
    ->with($banners)
    ->with($featured)
    ->with($newArrival)
    ->with($categories);
}

}
