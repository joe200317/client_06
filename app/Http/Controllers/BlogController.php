<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('pages.blogs', [
            'blogs' => Blog::published()->paginate(9),
        ]);
    }

    public function show(Blog $blog): View
    {
        abort_unless($blog->is_published, 404);

        return view('pages.blog-show', [
            'blog' => $blog,
            'related' => Blog::published()->where('id', '!=', $blog->id)->take(3)->get(),
        ]);
    }
}
