<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Testimonial;

class WebsiteController extends Controller
{
    public function index()
    {
        return view('website.home.index', ['posts' => $this->latestPosts(3)]);
    }

    public function platform()
    {
        return view('website.platform');
    }

    public function features()
    {
        return view('website.features');
    }

    public function about()
    {
        return view('website.about', ['posts' => $this->latestPosts(2)]);
    }

    public function stories()
    {
        $stories = Testimonial::active()->ordered()->get();

        abort_if($stories->isEmpty(), 404);

        return view('website.stories', ['stories' => $stories]);
    }

    private function latestPosts(int $count)
    {
        return rescue(fn () => Blog::published()->with('categories')->latest('published_at')->take($count)->get(), collect(), report: false);
    }
}
