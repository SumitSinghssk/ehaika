<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Support\SystemPages;

class WebsiteController extends Controller
{
    public function index()
    {
        return $this->system('home', ['posts' => $this->latestPosts(3)]);
    }

    public function platform()
    {
        return $this->system('platform');
    }

    public function features()
    {
        return $this->system('features');
    }

    public function about()
    {
        return $this->system('about', ['posts' => $this->latestPosts(2)]);
    }

    public function stories()
    {
        $stories = SystemPages::stories();

        abort_if($stories->isEmpty(), 404);

        return $this->system('stories', ['stories' => $stories]);
    }

    /**
     * Render a built-in page from its editable page record; fall back to the
     * original hard-coded view when there is no published record.
     */
    public static function system(string $key, array $data = [])
    {
        $def = SystemPages::get($key);
        $page = SystemPages::page($key);

        if (! $page) {
            return view($def['fallback'], $data);
        }

        return view('website.designed', [
            'page' => $page,
            'system' => $def,
            'ctx' => $data + ['from' => $key === 'home' ? 'home' : 'contact'],
        ]);
    }

    private function latestPosts(int $count)
    {
        return rescue(fn () => Blog::published()->with('categories')->latest('published_at')->take($count)->get(), collect(), report: false);
    }
}
