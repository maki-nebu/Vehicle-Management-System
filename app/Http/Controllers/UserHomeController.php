<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Directorate;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\HeadMessage;
use App\Models\Partner;
use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimony;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class UserHomeController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->take(14)->get();
        $departments = Department::all();
        $services = Service::latest()->take(14)->get();
        $directorates = Directorate::all();
        $events = Event::latest()->take(5)->get();
        $galleries = Gallery::latest()->take(5)->get();
        $publications = Publication::latest()->take(5)->get();
        $blogs = Blog::latest()->take(3)->get();
        $setting = Setting::find(1);
        $head_message = HeadMessage::find(1);
        return view('welcome', compact('banners', 'setting', 'events', 'galleries', 'blogs', 'departments', 'head_message', 'publications', 'directorates', 'services'));
    }
    public function events()
    {
        $banners = Banner::all();
        $events = Event::latest()->take(5)->get();
        $setting = Setting::find(1);
        return view('front.events', compact('banners', 'setting', 'events'));
    }
    public function eventDetail ($slug)
    {
        $event = Event::where('slug', $slug)->first();
        $categories = EventCategory::latest()->take(5)->get();
        $related = Event::where('event_category_id', $event->event_category_id)->get();
        $setting = Setting::find(1);
        return view('front.eventsdetail', compact('setting', 'event', 'categories', 'related'));
    }
    public function blogs()
    {
        $blogs = Blog::latest()->take(5)->get();
        $categories = BlogCategory::latest()->take(5)->get();
        $setting = Setting::find(1);
        return view('front.blogs', compact('setting', 'blogs', 'categories'));
    }
    public function publications()
    {
        $publications = Publication::latest()->take(500)->get();
        $categories = PublicationCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);
        return view('front.pubs', compact('setting', 'publications', 'categories'));
    }
    public function publicationDetail($slug)
    {
        $publication = Publication::where('slug', $slug)->first();
        $categories = PublicationCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);
        return view('front.pubdetail', compact('setting', 'publication', 'categories'));
    }
    public function publicationCategory($name)
    {
        $category = PublicationCategory::find($name);
        $publications = Publication::where('publication_category_id', $category->id)->orderByDesc('updated_at')->get();
        $categories = PublicationCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);
        return view('front.pubs', compact('setting', 'publications', 'categories'));
    }
    public function departments()
    {
        $departments = Department::latest()->take(500)->get();
        $setting = Setting::find(1);
        return view('front.departments', compact('setting', 'departments'));
    }
    public function departmentDetail ($slug)
    {
        $department = Department::where('slug', $slug)->first();
        $departments = Department::latest()->take(500)->get();
        $services = Service::where('directorate_id', $department->id)->get();
        $setting = Setting::find(1);
        return view('front.departmentdetail', compact('setting', 'department', 'services', 'departments'));
    }
    public function directorates()
    {
        $directorates = Directorate::latest()->take(500)->get();
        $setting = Setting::find(1);
        return view('front.directorates', compact('setting', 'directorates'));
    }
    public function directorateDetail ($slug)
    {
        $directorate = Directorate::where('slug', $slug)->first();
        $directorates = Directorate::latest()->take(500)->get();
        $services = Service::where('directorate_id', $directorate->id)->get();
        $setting = Setting::find(1);
        return view('front.directoratedetail', compact('setting', 'directorate', 'services', 'directorates'));
    }
    
    public function serviceDetail ($id)
    {
        $service = Service::find($id);
        $services = Service::where('directorate_id', $service->directorate_id)->get();
        $setting = Setting::find(1);
        return view('front.servicedetail', compact('setting', 'services', 'service'));
    }
    public function services ()
    {
        $services = Service::all();
        $setting = Setting::find(1);
        return view('front.services', compact('setting', 'services'));
    }
    public function eventCategory($name)
    {
        $category = EventCategory::where('name', $name)->first();
        $events = Event::where('event_category_id', $category->id)->orderByDesc('updated_at')->get();
        $categories = EventCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);
        return view('front.events', compact('setting', 'events', 'categories'));
    }
    public function blogDetail($slug)
    {
        $blog = Blog::where('blog_slug', $slug)->first();
        $categories = BlogCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);
        return view('front.blogdetail', compact('setting', 'blog', 'categories'));
    }
    public function addComment(Request $request, $slug)
    {
        $blog = Blog::where('blog_slug', $slug)->first();
        $this->validate($request, [
            'name' => 'string|max:255',
            'email' => 'required|email',
            'content' => 'required',
        ]);
        // dd($request->all());
        Comment::Create([
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
            'blog_id' => $blog->id,

        ]);
        Alert::success('Success', 'Your Message Successfully Delivered');
        return redirect()->back();
    }
    public function blogCategory($name)
    {
        $category = BlogCategory::where('name', $name)->first();
        $blogs = Blog::where('blog_category_id', $category->id)->orderByDesc('updated_at')->get();
        $categories = BlogCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);
        return view('front.blogs', compact('setting', 'blogs', 'categories'));
    }
    public function blogSearch(Request $request)
    {
        $searchTerm = $request->input('search');
        // Perform the search using the search term
        $blogs = Blog::where('blog_title', 'like', '%' . $searchTerm . '%')
            ->orWhere('description', 'like', '%' . $searchTerm . '%')
            ->paginate(10);
        $categories = BlogCategory::orderByDesc('updated_at')->get();
        $setting = Setting::find(1);

        return view('front.blogs', compact('blogs', 'categories', 'setting'));
    }

    public function privacypolicy()
    {
        $setting = Setting::find(1);
        return view('front.privacypolicy', compact('setting', 'services'));
    }
    public function contact()
    {
        $setting = Setting::find(1);
        return view('front.contactus', compact('setting'));
    }
    public function galleries()
    {
        $setting = Setting::find(1);
        $galleries = Gallery::all();
        return view('front.gallery', compact('setting', 'galleries'));
    }
    public function about()
    {
        $setting = Setting::find(1);
        $partners = Partner::all();
        $testimonies = Testimony::all();
        return view('front.about', compact('setting', 'partners', 'testimonies'));
    }
    public function faqs()
    {
        $setting = Setting::find(1);
        $faqs = Faq::all();
        return view('front.faq', compact('setting', 'faqs'));
    }
    public function contactusmessage(Request $request)
    {
        $this->validate($request, [
            'name' => 'string|max:255',
            'message' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ]);
        // dd($request->all());
        Contact::Create([
            'email' => $request->email,
            'name' => $request->name,
            'phone' => $request->phone,
            'message' => $request->message,

        ]);
        Alert::success('Success', 'Your Message Successfully Delivered');
        return redirect()->back();
    }
}
