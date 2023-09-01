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
use App\Models\History;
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
        try {
            $banners = Banner::where('status', 1)->latest()->get();
            $departments = Department::where('status', 1)->latest()->get();
            $services = Service::where('status', 1)->latest()->take(14)->get();
            $directorates = Directorate::where('status', 1)->latest()->get();
            $events = Event::where('status', 1)->latest()->take(5)->get();
            $galleries = Gallery::where('status', 1)->latest()->take(5)->get();
            $publications = Publication::where('status', 1)->latest()->take(5)->get();
            $blogs = Blog::where('status', 1)->latest()->take(3)->get();
            $setting = Setting::find(1);
            $head_message = HeadMessage::find(1);
            $featured_news = Blog::latest()->first();
            return view('welcome', compact('featured_news', 'banners', 'setting', 'events', 'galleries', 'blogs', 'departments', 'head_message', 'publications', 'directorates', 'services'));
        } catch (\Throwable $th) {
            $setting = Setting::find(1);
            return view('front.wrong', compact('setting'));
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function events()
    {
        try {
            $banners = Banner::all();
            $events = Event::latest()->take(500)->get();
            $categories = EventCategory::where('status', 1)->latest()->take(5)->get();
            $setting = Setting::find(1);
            return view('front.events', compact('banners', 'setting', 'events', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function eventDetail($slug)
    {
        try {
            $event = Event::where('slug', $slug)->first();
            $categories = EventCategory::where('status', 1)->latest()->take(5)->get();
            $related = Event::where('event_category_id', $event->event_category_id)->get();
            $setting = Setting::find(1);
            return view('front.eventsdetail', compact('setting', 'event', 'categories', 'related'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function blogs()
    {
        try {
            $blogs = Blog::latest()->take(5)->get();
            $categories = BlogCategory::where('status', 1)->latest()->take(5)->get();
            $setting = Setting::find(1);
            return view('front.blogs', compact('setting', 'blogs', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function publications()
    {
        try {
            $publications = Publication::latest()->take(500)->get();
            $categories = PublicationCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.pubs', compact('setting', 'publications', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function publicationDetail($slug)
    {
        try {
            $publication = Publication::where('slug', $slug)->first();
            $categories = PublicationCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.pubdetail', compact('setting', 'publication', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function publicationCategory($name)
    {
        try {
            $category = PublicationCategory::find($name);
            $publications = Publication::where('publication_category_id', $category->id)->latest()->get();
            $categories = PublicationCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.pubs', compact('setting', 'publications', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function departments()
    {
        try {
            $departments = Department::where('status', 1)->latest()->take(500)->get();
            $setting = Setting::find(1);
            return view('front.departments', compact('setting', 'departments'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function departmentDetail($slug)
    {
        try {
            $department = Department::where('slug', $slug)->first();
            $departments = Department::where('status', 1)->latest()->take(500)->get();
            $services = Service::where('status', 1)->where('directorate_id', $department->id)->get();
            $setting = Setting::find(1);
            return view('front.departmentdetail', compact('setting', 'department', 'services', 'departments'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function directorates()
    {
        try {
            $directorates = Directorate::where('status', 1)->latest()->take(500)->get();
            $setting = Setting::find(1);
            return view('front.directorates', compact('setting', 'directorates'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function directorateDetail($slug)
    {
        try {
            $directorate = Directorate::where('slug', $slug)->first();
            $directorates = Directorate::where('status', 1)->latest()->take(500)->get();
            $services = Service::where('status', 1)->where('directorate_id', $directorate->id)->get();
            $setting = Setting::find(1);
            return view('front.directoratedetail', compact('setting', 'directorate', 'services', 'directorates'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }

    public function serviceDetail($id)
    {
        try {
            $service = Service::find($id);
            $services = Service::where('status', 1)->where('directorate_id', $service->directorate_id)->get();
            $setting = Setting::find(1);
            return view('front.servicedetail', compact('setting', 'services', 'service'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function services()
    {
        try {
            $services = Service::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.services', compact('setting', 'services'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function eventCategory($name)
    {
        try {
            $category = EventCategory::where('name', $name)->first();
            $events = Event::where('event_category_id', $category->id)->latest()->get();
            $categories = EventCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.events', compact('setting', 'events', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function filterEvents(Request $request)
    {
        $categories = EventCategory::where('status', 1)->latest()->take(5)->get();
        $setting = Setting::find(1);
        $eventCategoryId = $request->input('event_category_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Build your query based on the filter parameters
        $events = Event::query();

        if ($eventCategoryId) {
            $events->where('event_category_id', $eventCategoryId);
        }

        if ($startDate) {
            $events->whereDate('start_date', '>=', $startDate);
        }

        if ($endDate) {
            $events->whereDate('end_date', '<=', $endDate);
        }

        $events = $events->get();
        return view('front.events', compact('events', 'categories', 'setting'));
    }

    public function blogDetail($slug)
    {
        try {
            $blog = Blog::where('blog_slug', $slug)->first();
            $categories = BlogCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.blogdetail', compact('setting', 'blog', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function addComment(Request $request, $slug)
    {
        try {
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
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function blogCategory($name)
    {
        try {
            $category = BlogCategory::where('name', $name)->first();
            $blogs = Blog::where('blog_category_id', $category->id)->latest()->get();
            $categories = BlogCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);
            return view('front.blogs', compact('setting', 'blogs', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function blogSearch(Request $request)
    {
        try {
            $searchTerm = $request->input('search');
            // Perform the search using the search term
            $blogs = Blog::where('blog_title', 'like', '%' . $searchTerm . '%')
                ->orWhere('description', 'like', '%' . $searchTerm . '%')
                ->paginate(10);
            $categories = BlogCategory::where('status', 1)->latest()->get();
            $setting = Setting::find(1);

            return view('front.blogs', compact('blogs', 'categories', 'setting'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }

    public function privacypolicy()
    {
        try {
            $setting = Setting::find(1);
            return view('front.privacypolicy', compact('setting', 'services'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function contact()
    {
        try {
            $setting = Setting::find(1);
            return view('front.contactus', compact('setting'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function galleries()
    {
        try {
            $setting = Setting::find(1);
            $galleries = Gallery::all();
            return view('front.gallery', compact('setting', 'galleries'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function about()
    {
        try {
            $setting = Setting::find(1);
            $partners = Partner::all();
            $testimonies = Testimony::all();
            $histories = History::all();
            return view('front.about', compact('setting', 'partners', 'testimonies', 'histories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function faqs()
    {
        try {
            $setting = Setting::find(1);
            $faqs = Faq::all();
            return view('front.faq', compact('setting', 'faqs'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function contactusmessage(Request $request)
    {
        try {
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
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
}
