<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Models\ColumnPreference;
use App\Services\Admin\BannerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class BannerController extends Controller
{
    protected $bannerService;
    
    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }

    public function index()
    {
        Session::put('page', 'banners');
        $result = $this->bannerService->banners();
        
        if ($result['status'] === 'error') {
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }

        $banners = $result['banners'];
        $bannersModule = $result['bannersModule'];
        
        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'banners')
            ->first();
            
        $bannersSavedOrder = $columnPrefs && $columnPrefs->column_order 
            ? json_decode($columnPrefs->column_order, true) 
            : [];
            
        $bannersHiddenCols = $columnPrefs && $columnPrefs->hidden_columns 
            ? json_decode($columnPrefs->hidden_columns, true) 
            : [];

        return view('admin.banners.index', compact(
            'banners',
            'bannersModule',
            'bannersSavedOrder',
            'bannersHiddenCols'
        ));
    }

    public function create()
    {
        Session::put('page', 'banners');
        $title = "Add Banner";
        $banner = new Banner();
        return view('admin.banners.add_edit_banner', compact('title'));
    }

    public function store(BannerRequest $request)
    {
        $message = $this->bannerService->addEditBanner($request);
        return redirect()->route('banners.index')->with('success_message', $message);
        // return redirect('admin/banners')->with('success_message', $message);
    }

    public function edit($id)
    {
        Session::put('page', 'banners');
        $title = "Edit Banner";
        $banner = Banner::findOrFail($id);
        return view('admin.banners.add_edit_banner', compact('title', 'banner'));
    }

    public function update(BannerRequest $request, $id)
    {
        $request->merge(['id' => $id]);
        $message = $this->bannerService->addEditBanner($request, $id);
        return redirect('admin/banners')->with('success_message', $message);
    }

   public function destroy($id)
{
    try {
        $result = $this->bannerService->deleteBanner($id);
        return redirect()->back()->with('success_message', $result['message']);
    } catch (\Exception $e) {
        return redirect()->back()->with('error_message', 'Error al eliminar el banner: ' . $e->getMessage());
    }
}

 public function updateBannerStatus(Request $request)
{
    if ($request->ajax()) {
        $request->validate([
            'banner_id' => 'required|integer|exists:banners,id',
            'status' => 'required|in:Active,Inactive'
        ]);
        
        $status = $this->bannerService->updateBannerStatus($request->all());
        
        return response()->json([
            'status' => $status,
            'banner_id' => $request->banner_id,
            'message' => 'Estado actualizado correctamente'
        ]);
    }
    
    return response()->json(['error' => 'Petición inválida'], 400);
}
}