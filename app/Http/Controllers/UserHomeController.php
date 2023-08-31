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
            return view('welcome', compact('banners', 'setting', 'events', 'galleries', 'blogs', 'departments', 'head_message', 'publications', 'directorates', 'services'));
        } catch (\Throwable $th) {
            $setting = Setting::find(1);
            return view('front.wrong', compact('setting'));
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function events()
    {
        try {
            $banners = Banner::all();
            $events = Event::latest()->take(5)->get();
            $setting = Setting::find(1);
            return view('front.events', compact('banners', 'setting', 'events'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function eventDetail($slug)
    {
        try {
            $event = Event::where('slug', $slug)->first();
            $categories = EventCategory::latest()->take(5)->get();
            $related = Event::where('event_category_id', $event->event_category_id)->get();
            $setting = Setting::find(1);
            return view('front.eventsdetail', compact('setting', 'event', 'categories', 'related'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function blogs()
    {
        try {
            $blogs = Blog::latest()->take(5)->get();
            $categories = BlogCategory::latest()->take(5)->get();
            $setting = Setting::find(1);
            return view('front.blogs', compact('setting', 'blogs', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function publications()
    {
        try {
            $publications = Publication::latest()->take(500)->get();
            $categories = PublicationCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);
            return view('front.pubs', compact('setting', 'publications', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function publicationDetail($slug)
    {
        try {
            $publication = Publication::where('slug', $slug)->first();
            $categories = PublicationCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);
            return view('front.pubdetail', compact('setting', 'publication', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function publicationCategory($name)
    {
        try {
            $category = PublicationCategory::find($name);
            $publications = Publication::where('publication_category_id', $category->id)->orderByDesc('updated_at')->get();
            $categories = PublicationCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);
            return view('front.pubs', compact('setting', 'publications', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function departments()
    {
        try {
            $departments = Department::latest()->take(500)->get();
            $setting = Setting::find(1);
            return view('front.departments', compact('setting', 'departments'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function departmentDetail($slug)
    {
        try {
            $department = Department::where('slug', $slug)->first();
            $departments = Department::latest()->take(500)->get();
            $services = Service::where('directorate_id', $department->id)->get();
            $setting = Setting::find(1);
            return view('front.departmentdetail', compact('setting', 'department', 'services', 'departments'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function directorates()
    {
        try {
            $directorates = Directorate::latest()->take(500)->get();
            $setting = Setting::find(1);
            return view('front.directorates', compact('setting', 'directorates'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function directorateDetail($slug)
    {
        try {
            $directorate = Directorate::where('slug', $slug)->first();
            $directorates = Directorate::latest()->take(500)->get();
            $services = Service::where('directorate_id', $directorate->id)->get();
            $setting = Setting::find(1);
            return view('front.directoratedetail', compact('setting', 'directorate', 'services', 'directorates'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }

    public function serviceDetail($id)
    {
        try {
            $service = Service::find($id);
            $services = Service::where('directorate_id', $service->directorate_id)->get();
            $setting = Setting::find(1);
            return view('front.servicedetail', compact('setting', 'services', 'service'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function services()
    {
        try {
            $services = Service::all();
            $setting = Setting::find(1);
            return view('front.services', compact('setting', 'services'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function eventCategory($name)
    {
        try {
            $category = EventCategory::where('name', $name)->first();
            $events = Event::where('event_category_id', $category->id)->orderByDesc('updated_at')->get();
            $categories = EventCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);
            return view('front.events', compact('setting', 'events', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function blogDetail($slug)
    {
        try {
            $blog = Blog::where('blog_slug', $slug)->first();
            $categories = BlogCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);
            return view('front.blogdetail', compact('setting', 'blog', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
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
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function blogCategory($name)
    {
        try {
            $category = BlogCategory::where('name', $name)->first();
            $blogs = Blog::where('blog_category_id', $category->id)->orderByDesc('updated_at')->get();
            $categories = BlogCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);
            return view('front.blogs', compact('setting', 'blogs', 'categories'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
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
            $categories = BlogCategory::orderByDesc('updated_at')->get();
            $setting = Setting::find(1);

            return view('front.blogs', compact('blogs', 'categories', 'setting'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }

    public function privacypolicy()
    {
        try {
            $setting = Setting::find(1);
            return view('front.privacypolicy', compact('setting', 'services'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function contact()
    {
        try {
            $setting = Setting::find(1);
            return view('front.contactus', compact('setting'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function galleries()
    {
        try {
            $setting = Setting::find(1);
            $galleries = Gallery::all();
            return view('front.gallery', compact('setting', 'galleries'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function about()
    {
        try {
            $setting = Setting::find(1);
            $partners = Partner::all();
            $testimonies = Testimony::all();
            return view('front.about', compact('setting', 'partners', 'testimonies'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
    public function faqs()
    {
        try {
            $setting = Setting::find(1);
            $faqs = Faq::all();
            return view('front.faq', compact('setting', 'faqs'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', (string) $th);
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
            return redirect()->back()->with('infoMsg', (string) $th);
        }
    }
}
