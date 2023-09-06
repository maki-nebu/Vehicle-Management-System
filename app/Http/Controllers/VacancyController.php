<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Vacancy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Alert;

class VacancyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vacancy_access', ['only' => ['index', 'show']]);
        $this->middleware('permission:vacancy_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:vacancy_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:vacancy_delete', ['only' => ['destroy']]);
        $this->middleware('permission:application_access', ['only' => ['index', 'show']]);
        $this->middleware('permission:application_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:application_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:application_delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        try {
            $vacancies = Vacancy::all();
            return view('admin.vacancy.index', compact('vacancies'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function create()
    {
        try {
            return view('admin.vacancy.create');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function applications($id)
    {
        try {
            $vacancy = Vacancy::find($id);
            return view('admin.vacancy.applications', compact('vacancy'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function enable($id)
    {
        try {
            $vacancy = Vacancy::find($id);
            if ($vacancy->is_enabled == 1) {
                $vacancy->is_enabled = 0;
                $vacancy->save();
                $log = new Log();
                $log->action = "A Vacancy Disabled";
                $log->user_id = Auth::user()->id;
                $log->save();

                return redirect()->route('admin.vacancies')->with('successMsg', 'Vacancy Successfully Disabled');
            } else {
                $vacancy->is_enabled = 1;
                $vacancy->save();
                $log = new Log();
                $log->action = "A Vacancy Enabled";
                $log->user_id = Auth::user()->id;
                $log->save();
                return redirect()->route('admin.vacancies')->with('successMsg', 'Vacancy Successfully Enabled!');
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function store(Request $request)
    {
        try {
            $this->validate($request, [
                'job_title' => 'required',
                'location' => 'required',
                'career_level' => 'required',
                'employment_type' => 'required',
                'job_description' => 'required',
                'job_requirements' => 'required',
                'how_to_apply' => 'required',
                'email' => 'required',
                'phone' => 'required',

            ]);
            $vacancy = Vacancy::create([
                'job_title' => $request->job_title,
                'slug' => Str::slug($request->job_title),
                'location' => $request->location,
                'career_level' => $request->career_level,
                'employment_type' => $request->employment_type,
                'job_description' => $request->job_description,
                'job_requirements' => $request->job_requirements,
                'how_to_apply' => $request->how_to_apply,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);
            $vacancy->save();

            $log = new Log();
            $log->action = "A New Vacancy Created";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->route('admin.vacancies')->with('successMsg', 'Vacancy Successfully Saved!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function edit($id)
    {
        try {
            $vacancy = Vacancy::find($id);
            return view('admin.vacancy.edit', compact('vacancy'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        try {
            $this->validate($request, [
                'job_title' => 'required',
                'location' => 'required',
                'career_level' => 'required',
                'employment_type' => 'required',
                'job_description' => 'required',
                'job_requirements' => 'required',
                'how_to_apply' => 'required',
                'email' => 'required',
                'phone' => 'required',

            ]);
            $vacancy = Vacancy::find($id);
            $vacancy->job_title = $request->job_title;
            $vacancy->slug = Str::slug($request->job_title);
            $vacancy->location = $request->location;
            $vacancy->career_level = $request->career_level;
            $vacancy->employment_type = $request->employment_type;
            $vacancy->job_description = $request->job_description;
            $vacancy->job_requirements = $request->job_requirements;
            $vacancy->how_to_apply = $request->how_to_apply;
            $vacancy->email = $request->email;
            $vacancy->phone = $request->phone;
            $vacancy->save();

            $log = new Log();
            $log->action = "A vacancy information updated";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->route('admin.vacancies')->with('successMsg', 'Vacancy Updated!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function delete($id)
    {
        try {
            $vacancy = Vacancy::find($id);
            $vacancy->delete();
            $log = new Log();
            $log->action = "A vacancy deleted";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->back()->with('successMsg', 'Vacancy successfully Deleted!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function status($id)
    {
        try {
            $item = Vacancy::findOrFail($id);
            $item->status = !$item->status;
            $item->save();
            $log = new Log();
            $log->action = "A Vacancy activated / deactivated";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->back()->with('successMsg', 'Vacancy Activated / Deactivated!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
}
