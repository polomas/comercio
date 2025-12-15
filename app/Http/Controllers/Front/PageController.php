<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function show($url)
    {
        $page = Page::where('url', $url)->firstOrFail();

        return view('front.pages.show', compact('page'));
    }
}
