<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function missionVision(): View
    {
        return view('pages.mission-vision');
    }

    public function testimonials(): View
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::active()->get(),
        ]);
    }

    public function gallery(): View
    {
        return view('pages.gallery', [
            'galleryItems' => GalleryItem::active()->get(),
        ]);
    }

    public function books(): View
    {
        return view('pages.books', [
            'books' => Book::active()->get(),
        ]);
    }

    public function bookShow(Book $book): View
    {
        abort_unless($book->is_active, 404);

        return view('pages.book-show', [
            'book' => $book,
        ]);
    }
}
