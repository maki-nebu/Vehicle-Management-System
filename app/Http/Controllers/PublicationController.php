<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Publication;
use App\Models\PublicationCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::all();
        return view('admin.publication.index', compact('publications'));
    }
    public function create()
    {
        $publicationcategories = PublicationCategory::all();
        return view('admin.publication.create', compact('publicationcategories'));
    }
    public function edit($id)
    {
        $publication = Publication::find($id);
        $publicationcategories = PublicationCategory::all();
        return view('admin.publication.edit', compact('publication', 'publicationcategories'));
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'publication_category_id' => 'required',
            'description' => 'required',
            'file' => 'required|mimes:pdf,doc,docx|max:5048',
            'cover_image' => 'required|mimes:jpeg,jpg,bmp,png,svg',
        ]);

        $cover_image = $request->file('cover_image');
        $file = $request->file('file');
        $slug = Str::slug($request->title);
        if (isset($cover_image)) {
            $currentDate = Carbon::now()->toDateString();
            $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $cover_image->getClientOriginalExtension();

            if (!file_exists('uploads/Publication')) {
                mkdir('uploads/Publication', 0777, true);
            }
            $cover_image->move('uploads/Publication', $imagename);
        } else {
            $imagename = "default.png";
        }

        if (isset($file)) {
            $currentDate = Carbon::now()->toDateString();
            $filename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

            if (!file_exists('uploads/Publication')) {
                mkdir('uploads/Publication', 0777, true);
            }
            $file->move('uploads/Publication', $filename);
        } else {
            $filename = "default.png";
        }

        $publication = Publication::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'publication_category_id' => $request->publication_category_id,
            'description' => $request->description,
            'file' => $filename,
            'cover_image' => $imagename,
        ]);
        $publication->save();

        $log = new Log();
        $log->action = "A New Publication Created";
        $log->user_id = Auth::user()->id;
        $log->save();
        toast('Publication Successfully Saved!', 'success');
        return redirect()->route('admin.publications');
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required',
            'publication_category_id' => 'required',
            'description' => 'required',
            'file' => 'nullable|mimes:pdf,doc,docx|max:5048',
            'cover_image' => 'nullable|mimes:jpeg,jpg,bmp,png,svg',
        ]);
        $publication = Publication::find($id);


        $cover_image = $request->file('cover_image');
        $file = $request->file('file');
        $slug = Str::slug($request->title);
        if ($request->hasFile('cover_image')) {
            if (isset($cover_image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $cover_image->getClientOriginalExtension();

                if (!file_exists('uploads/Publication')) {
                    mkdir('uploads/Publication', 0777, true);
                }
                $cover_image->move('uploads/Publication', $imagename);
                $publication->cover_image = $cover_image;
            } else {
                $imagename = "default.png";
            }
        }
        if ($request->hasFile('file')) {
            if (isset($file)) {
                $currentDate = Carbon::now()->toDateString();
                $filename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

                if (!file_exists('uploads/Publication')) {
                    mkdir('uploads/Publication', 0777, true);
                }
                $file->move('uploads/Publication', $filename);
                $publication->file = $filename;
            } else {
                $filename = "default.png";
            }
        }
        $publication->title = $request->title;
        $publication->publication_category_id = $request->publication_category_id;
        $publication->description = $request->description;
        $publication->save();

        $log = new Log();
        $log->action = "A publication information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.publications')->with('successMsg', 'Publication Updated!');
    }
    public function restore(int $id)
    {
        $publication = Publication::onlyTrashed()->findOrFail($id);
        $publication->restore();
        toast('Publication Restored!', 'success');
        return redirect()->back();
    }
    public function onlyTrashed()
    {
        $publications = Publication::onlyTrashed()->get();
        return view('admin.publication.trashed', compact('publications'));
    }
    public function permanent(Request $request, $id)
    {
        Publication::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = " An Publication deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        toast('Permanently Deleted Succesfully!', 'success');
        return redirect()->back();
    }
    public function delete(Request $request, $id)
    {
        $publication = Publication::find($id);
        $publication->delete();
        $log = new Log();
        $log->action = " An Publication deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        toast('Permanently Deleted Succesfully!', 'success');
        return redirect()->back();
    }
}
