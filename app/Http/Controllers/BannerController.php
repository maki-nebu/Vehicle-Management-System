<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Log;
use App\Testimony;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderByDesc('updated_at')->get();
        return view('admin.banner.index', compact('banners'));
    }
    public function create()
    {
        return view('admin.banner.create');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'title_am' => 'required',
            'subtitle_am' => 'required',
            'title_en' => 'required',
            'subtitle_en' => 'required',
            'title_or' => 'required',
            'subtitle_or' => 'required',
            'image' => 'required|mimes:jpeg,jpg,bmp,png,svg',
        ]);

        $image = $request->file('image');
        $slug = Str::slug($request->name);
        if (isset($image)) {
            $currentDate = Carbon::now()->toDateString();
            $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            if (!file_exists('uploads/Banner')) {
                mkdir('uploads/Banner', 0777, true);
            }
            $image->move('uploads/Banner', $imagename);
        } else {
            $imagename = "default.png";
        }
        $banner = Banner::create([
            'title_am' => $request->title_am,
            'subtitle_am' => $request->subtitle_am,
            'title_en' => $request->title_en,
            'subtitle_en' => $request->subtitle_en,
            'title_or' => $request->title_or,
            'subtitle_or' => $request->subtitle_or,
            'image' => $imagename,
        ]);
        $banner->save();

        $log = new Log();
        $log->action = "A New Banner Created";
        $log->user_id = Auth::user()->id;
        $log->save();

        return redirect()->route('admin.banners')->with('successMsg', 'Slider Successfully Saved');
    }
    public function edit($id)
    {
        $banner = Banner::find($id);
        return view('admin.banner.edit', compact('banner'));
    }
    public function bannerupdate(Request $request, $id)
    {
        $this->validate($request, [
            'subtitle' => 'required',
            'title' => 'required',
        ]);
        $banner = Banner::find($id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $slug = Str::slug($request->name);
            if (isset($image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                if (!file_exists('uploads/Banner')) {
                    mkdir('uploads/Banner', 0777, true);
                }
                $image->move('uploads/Banner', $imagename);
                $banner->image = $imagename;
            } else {
                $imagename = "default.png";
                $banner->image = $imagename;
            }
        }
        $banner->title_en = $request->title_en;
        $banner->subtitle_en = $request->subtitle_en;
        $banner->title_am = $request->title_am;
        $banner->subtitle_am = $request->subtitle_am;
        $banner->title_or = $request->title_or;
        $banner->subtitle_or = $request->subtitle_or;
        $banner->save();

        $log = new Log();
        $log->action = "A Slider information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.banners')->with('successMsg', 'Slider Successfully Updated!');
    }
    public function restore(int $id)
    {
        $banner = Banner::onlyTrashed()->findOrFail($id);
        $banner->restore();
        return redirect()->back()->with( 'successMsg', 'Banner Restored!');
    }
    public function onlyTrashed()
    {
        $banners = Banner::onlyTrashed()->get();
        return view('admin.banner.trashed', compact('banners'));
    }
    public function permanent(Request $request, $id)
    {
        Banner::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = " An Banner deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Permanently Deleted Succesfully!' );
    }
    public function delete($id)
    {
        $banner = Banner::find($id);
        $banner->delete();
        $log = new Log();
        $log->action = "A banner deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Slider Successfully Deleted!');
    }
}
