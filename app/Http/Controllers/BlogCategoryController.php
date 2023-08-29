<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index(Request $request)
    {
        $categories = BlogCategory::orderByDesc('updated_at')->get();
        return view('admin.blogcategory.index', compact('categories'));
    }
    public function create()
    {
        return view('admin.blogcategory.create');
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

            if (!file_exists('uploads/BlogCategory')) {
                mkdir('uploads/BlogCategory', 0777, true);
            }
            $image->move('uploads/BlogCategory', $imagename);
        } else {
            $imagename = "default.png";
        }
        $blogcategory = BlogCategory::create([
            'name' => $request->name,
            'image' => $imagename,
        ]);

        $blogcategory->save();
        $log = new Log();
        $log->action = "A new  car category created";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.blogcategories')->with('successMsg', 'A  Blog Category Successfully Saved!');
    }


    public function edit(Request $request, $id)
    {
        $category = BlogCategory::find($id);
        return view('admin.blogcategory.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);
        $blogcategory = BlogCategory::find($id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $slug = Str::slug($request->name);
            if (isset($image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                if (!file_exists('uploads/BlogCategory')) {
                    mkdir('uploads/BlogCategory', 0777, true);
                }
                $image->move('uploads/BlogCategory', $imagename);
                $blogcategory->image = $imagename;
            } else {
                $imagename = "default.png";
                $blogcategory->image = $imagename;
            }
        }
        $blogcategory->name = $request->name;

        $blogcategory->save();
        $log = new Log();
        $log->action = "A  car category information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.blogcategories')->with('successMsg', 'A  Blog Category Updated Saved!');
    }

    public function restore(int $id)
    {
        $gallery = BlogCategory::onlyTrashed()->findOrFail($id);
        $gallery->restore();
        return redirect()->back()->with('successMsg', 'A Blog Category Restored!');
    }
    public function onlyTrashed()
    {
        $categories = BlogCategory::onlyTrashed()->get();
        return view('admin.blogcategory.trashed', compact('categories'));
    }
    public function permanent(Request $request, $id)
    {
        BlogCategory::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = "A  Blog Category deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Permanently Deleted Succesfully!');
    }
    public function Delete(Request $request, $id)
    {
        $blogcategory = BlogCategory::find($id);
        $blogcategory->delete();
        $log = new Log();
        $log->action = "A  Blog Category Deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Deleted Succesfully!');
    }
}
