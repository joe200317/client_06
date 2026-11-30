<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'services' => Service::active()->take(4)->get(),
            'testimonials' => Testimonial::active()->take(3)->get(),
            'blogs' => Blog::published()->take(3)->get(),
            'galleryItems' => GalleryItem::active()->take(4)->get(),
        ]);
    }
}
