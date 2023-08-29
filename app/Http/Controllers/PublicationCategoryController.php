<?php

namespace App\Http\Controllers;

use App\Models\PublicationCategory;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PublicationCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $categories = PublicationCategory::orderByDesc('updated_at')->get();
        return view('admin.publicationcategory.index', compact('categories'));
    }
    public function create()
    {
        return view('admin.publicationcategory.create');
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

            if (!file_exists('uploads/PublicationCategory')) {
                mkdir('uploads/PublicationCategory', 0777, true);
            }
            $image->move('uploads/PublicationCategory', $imagename);
        } else {
            $imagename = "default.png";
        }
        $publicationcategory = PublicationCategory::create([
            'name' => $request->name,
            'image' => $imagename,
        ]);

        $publicationcategory->save();
        $log = new Log();
        $log->action = "A new event category created";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.publicationcategories')->with('successMsg', 'An Publication Category Successfully Saved!');
    }


    public function edit(Request $request, $id)
    {
        $category = PublicationCategory::find($id);
        return view('admin.publicationcategory.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,bmp,png',
        ]);
        $publicationcategory = PublicationCategory::find($id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $slug = Str::slug($request->name);
            if (isset($image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                if (!file_exists('uploads/PublicationCategory')) {
                    mkdir('uploads/PublicationCategory', 0777, true);
                }
                $image->move('uploads/PublicationCategory', $imagename);
                $publicationcategory->image = $imagename;
            } else {
                $imagename = "default.png";
                $publicationcategory->image = $imagename;
            }
        }
        $publicationcategory->name = $request->name;

        $publicationcategory->save();
        $log = new Log();
        $log->action = "A  publication category information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.publicationcategories')->with('successMsg', 'An Publication Category Updated Saved!');
    }

    public function restore(int $id)
    {
        $gallery = PublicationCategory::onlyTrashed()->findOrFail($id);
        $gallery->restore();
        return redirect()->back()->with('successMsg', 'An Publication Category Restored!');
    }
    public function onlyTrashed()
    {
        $categories = PublicationCategory::onlyTrashed()->get();
        return view('admin.publicationcategory.trashed', compact('categories'));
    }
    public function permanent(Request $request, $id)
    {
        PublicationCategory::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = "An Publication Category deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Permanently Deleted Succesfully!');
    }
    public function Delete(Request $request, $id)
    {
        $publicationcategory = PublicationCategory::find($id);
        $publicationcategory->delete();
        $log = new Log();
        $log->action = "An Publication Category Deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Deleted Succesfully!');
    }
}
