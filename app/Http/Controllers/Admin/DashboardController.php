<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Book;
use App\Models\ContactSubmission;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\SessionBooking;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::count(),
                'blogs' => Blog::count(),
                'testimonials' => Testimonial::count(),
                'gallery' => GalleryItem::count(),
                'books' => Book::count(),
                'contacts' => ContactSubmission::count(),
                'unread_contacts' => ContactSubmission::where('is_read', false)->count(),
                'bookings' => SessionBooking::count(),
                'unread_bookings' => SessionBooking::where('is_read', false)->count(),
            ],
            'recentContacts' => ContactSubmission::latest()->take(5)->get(),
            'recentBookings' => SessionBooking::latest()->take(5)->get(),
        ]);
    }
}
