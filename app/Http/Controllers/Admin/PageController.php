<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::ordered()->paginate(20);
        session()->put('page', 'pages');
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        session()->put('page', 'pages');
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:pages,url',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'status' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $data['status'] = $request->has('status') ? (bool) $request->input('status') : true;

        try {
            Page::create($data);
            return redirect(url('admin/pages'))->with('success_message', 'Page created successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to create Page: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->withInput()->with('error_message', 'Failed to create page. Check logs for details.');
        }
    }

    public function edit(Page $page)
    {
        session()->put('page', 'pages');
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:pages,url,' . $page->id,
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'status' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $data['status'] = $request->has('status') ? (bool) $request->input('status') : false;

        try {
            $page->update($data);
            return redirect(url('admin/pages'))->with('success_message', 'Page updated successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to update Page: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->withInput()->with('error_message', 'Failed to update page. Check logs for details.');
        }
    }

    public function destroy(Page $page)
    {
        try {
            $page->delete();
            return redirect(url('admin/pages'))->with('success_message', 'Page deleted');
        } catch (\Throwable $e) {
            Log::error('Failed to delete Page: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error_message', 'Failed to delete page. Check logs for details.');
        }
    }
}
