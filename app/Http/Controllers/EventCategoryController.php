<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index(Request $request)
    {
        $categories = EventCategory::orderByDesc('updated_at')->get();
        return view('admin.eventcategory.index', compact('categories'));
    }
    public function create()
    {
        return view('admin.eventcategory.create');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'image' => 'required|mimes:jpeg,jpg,bmp,png',
        ]);
        $image = $request->file('image');
        $slug = Str::slug($request->name);

        if (isset($image)) {
            $currentDate = Carbon::now()->toDateString();
            $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            if (!file_exists('uploads/EventCategory')) {
                mkdir('uploads/EventCategory', 0777, true);
            }
            $image->move('uploads/EventCategory', $imagename);
        } else {
            $imagename = "default.png";
        }
        $eventcategory = EventCategory::create([
            'name' => $request->name,
            'image' => $imagename,
        ]);

        $eventcategory->save();
        $log = new Log();
        $log->action = "A new event category created";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.eventcategories')->with('successMsg', 'An Event Category Successfully Saved!');
    }


    public function edit(Request $request, $id)
    {
        $category = EventCategory::find($id);
        return view('admin.eventcategory.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);
        $eventcategory = EventCategory::find($id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $slug = Str::slug($request->name);
            if (isset($image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                if (!file_exists('uploads/EventCategory')) {
                    mkdir('uploads/EventCategory', 0777, true);
                }
                $image->move('uploads/EventCategory', $imagename);
                $eventcategory->image = $imagename;
            } else {
                $imagename = "default.png";
                $eventcategory->image = $imagename;
            }
        }
        $eventcategory->name = $request->name;

        $eventcategory->save();
        $log = new Log();
        $log->action = "A  car category information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.eventcategories')->with('successMsg', 'An Event Category Updated Saved!');
    }

    public function restore(int $id)
    {
        $gallery = EventCategory::onlyTrashed()->findOrFail($id);
        $gallery->restore();
        return redirect()->back()->with('successMsg', 'An Event Category Restored!');
    }
    public function onlyTrashed()
    {
        $categories = EventCategory::onlyTrashed()->get();
        return view('admin.eventcategory.trashed', compact('categories'));
    }
    public function permanent(Request $request, $id)
    {
        EventCategory::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = "An Event Category deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Permanently Deleted Succesfully!');
    }
    public function Delete(Request $request, $id)
    {
        $eventcategory = EventCategory::find($id);
        $eventcategory->delete();
        $log = new Log();
        $log->action = "An Event Category Deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Deleted Succesfully!');
    }
}
