<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Gallery;
use App\Models\Log;
use App\Testimony;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderByDesc('updated_at')->get();
        return view('admin.gallery.index', compact('galleries'));
    }
    public function create()
    {
        return view('admin.gallery.create');
    }
    public function store(Request $request)
    {
        $image = $request->file('file');
        $imageName = $image->getClientOriginalName();
        $image->move(public_path('Gallery'),$imageName);
        
        $imageUpload = new Gallery();
        $imageUpload->image = $imageName;
        $imageUpload->save();
        $log = new Log();
        $log->action = "A gallery added";
        $log->user_id = Auth::user()->id;
        $log->save();
        return response()->json(['success'=>$imageName]);
    }
    
    public function delete($id)
    {
        $gallery = Gallery::find($id);
        $gallery->delete();
        $log = new Log();
        $log->action = "A gallery deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Gallery Successfully Deleted!');
    }
}
