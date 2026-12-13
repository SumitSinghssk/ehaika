<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::query()
            ->active()
            ->with(['items', 'coverItem'])
            ->ordered()
            ->get()
            ->filter(fn (Gallery $gallery) => $gallery->items->isNotEmpty())
            ->values();

        return view('website.gallery.index', compact('galleries'));
    }
}
