<?php

namespace App\Http\Controllers;

use App\Models\{
    Banner,
    Blog,
    BlogCategory,
    Contact,
    Department,
    Event,
    EventCategory,
    Faq,
    Gallery,
    GalleryCategory,
    History,
    Publication,
    PublicationCategory,
    Service,
    Team,
    User
};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        // $counts = [
        //     'Banner' => Banner::count(),
        //     'Blog' => Blog::count(),
        //     'BlogCategory' => BlogCategory::count(),
        //     'Contact' => Contact::count(),
        //     'Department' => Department::count(),
        //     'Event' => Event::count(),
        //     'EventCategory' => EventCategory::count(),
        //     'Faq' => Faq::count(),
        //     'Gallery' => Gallery::count(),
        //     'GalleryCategory' => GalleryCategory::count(),
        //     'History' => History::count(),
        //     'Publication' => Publication::count(),
        //     'PublicationCategory' => PublicationCategory::count(),
        //     'Service' => Service::count(),
        //     'Team' => Team::count(),
        //     'User' => User::count(),
        // ];
        // return view('admin.dashboard', compact('counts'));
        return view('admin.dashboard');
    }
}
