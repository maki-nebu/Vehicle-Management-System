<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Directorate;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DirectorateController extends Controller
{

    public function index()
    {
        $directorates = Directorate::all();
        return view('admin.directorate.index', compact('directorates'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('admin.directorate.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'department_id' => 'required',
            'description' => 'required',
            'message' => 'required',
            'director_name' => 'required',
            'director_photo' => 'required|mimes:jpeg,jpg,bmp,png,svg',
        ]);
        $image1 = $request->file('director_photo');
        $slug = Str::slug($request->director_name);
        if (isset($image1)) {
            $currentDate = Carbon::now()->toDateString();
            $imagename1 = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image1->getClientOriginalExtension();

            if (!file_exists('uploads/Directorate')) {
                mkdir('uploads/Directorate', 0777, true);
            }
            $image1->move('uploads/Directorate', $imagename1);
        } else {
            $imagename1 = "default.png";
        }

        $directorate = Directorate::create([
            'name' => $request->name,
            'slug' => Str::slug($request->department_name),
            'department_id' => $request->department_id,
            'description' => $request->description,
            'message' => $request->message,
            'director_name' => $request->director_name,
            'director_photo' => $imagename1
        ]);
        $directorate->save();

        $log = new Log();
        $log->action = "A New Directorate Created";
        $log->user_id = Auth::user()->id;
        $log->save();

        return redirect()->route('admin.directorates')->with('successMsg', 'Directorate Successfully Saved');
    }


    public function edit($id)
    {
        $directorate = Directorate::find($id);
        $departments = Department::all();
        return view('admin.directorate.edit', compact('directorate','departments'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'department_name' => 'required',
            'description' => 'required',
            'director_name' => 'required',
            'director_photo' => 'nullable|mimes:jpeg,jpg,bmp,png,svg',
            'department_photo' => 'required|mimes:jpeg,jpg,bmp,png,svg',
            'vice_director' => 'required',
            'icon' => 'required',
            'vice_director_photo' => 'nullable|mimes:jpeg,jpg,bmp,png,svg',
        ]);

        $directorate = Directorate::find($id);
        $slug = Str::slug($request->director_name);

        if ($request->hasFile('director_photo')) {
            $image1 = $request->file('director_photo');
            $currentDate = Carbon::now()->toDateString();
            $imagename1 = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image1->getClientOriginalExtension();

            if (!file_exists('uploads/Directorate')) {
                mkdir('uploads/Directorate', 0777, true);
            }
            $image1->move('uploads/Directorate', $imagename1);
            $directorate->director_photo = $imagename1;
        } else {
            $imagename1 = "default.png";
        }
        if ($request->hasFile('department_photo')) {
            $image2 = $request->file('department_photo');
            $currentDate = Carbon::now()->toDateString();
            $imagename2 = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image2->getClientOriginalExtension();

            if (!file_exists('uploads/Directorate')) {
                mkdir('uploads/Directorate', 0777, true);
            }
            $image2->move('uploads/Directorate', $imagename2);
            $directorate->department_photo = $imagename2;
        } else {
            $imagename2 = "default.png";
        }
        
        if ($request->hasFile('vice_director_photo')) {
            $image2 = $request->file('vice_director_photo');
            $slug = Str::slug($request->vice_director);
            $currentDate = Carbon::now()->toDateString();
            $imagename2 = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image2->getClientOriginalExtension();
            
            if (!file_exists('uploads/Directorate')) {
                mkdir('uploads/Directorate', 0777, true);
            }
            $image2->move('uploads/Directorate', $imagename2);
            $directorate->vice_director_photo = $imagename2;
        } else {
            $imagename2 = "default.png";
        }
        $directorate->department_name = $request->department_name;
        $directorate->slug = Str::slug($request->department_name);
        $directorate->description = $request->description;
        $directorate->director_name = $request->director_name;
        $directorate->vice_director = $request->vice_director;
        $directorate->save();

        $log = new Log();
        $log->action = "A Directorate updated";
        $log->user_id = Auth::user()->id;
        $log->save();

        return redirect()->route('admin.directorate')->with('successMsg', 'Directorate Successfully Updated');
    }

    public function destroy(Directorate $directorate)
    {
        //
    }
}

