<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\PageContent;
use App\Support\SystemPages;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        // Built-in pages live at their own routes (/, /about, …); avoid a duplicate URL.
        if ($page->isSystem() && ($def = SystemPages::get($page->system_key))) {
            return redirect()->route($def['route'], status: 301);
        }

        if (PageContent::hasDesignedSections($page->content)) {
            return view('website.designed', compact('page'));
        }

        return view('website.page', compact('page'));
    }
}
