<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Log;
use App\Models\Service;
use App\Models\PublicationCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.service.index', compact('services'));
    }
    public function create()
    {
        $departments = Department::all();
        return view('admin.service.create', compact('departments'));
    }
    public function edit($id)
    {
        $service = Service::find($id);
        $departments = Department::all();
        return view('admin.service.edit', compact('service', 'departments'));
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'description' => 'required',
            'directorate_id' => 'required'
        ]);

        $service = Service::create([
            'name' => $request->name,
            'description' => $request->description,
            'directorate_id' => $request->directorate_id,
        ]);
        $service->save();

        $log = new Log();
        $log->action = "A New Service Created";
        $log->user_id = Auth::user()->id;
        $log->save();
        toast('Service Successfully Saved!', 'success');
        return redirect()->route('admin.services');
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'description' => 'required',
            'directorate_id' => 'required',
        ]);
        $service = Service::find($id);
        $service->name = $request->name;
        $service->description = $request->description;
        $service->directorate_id = $request->directorate_id;
        $service->save();

        $log = new Log();
        $log->action = "A service information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.services')->with('successMsg', 'Service Updated!');
    }
    public function restore(int $id)
    {
        $service = Service::onlyTrashed()->findOrFail($id);
        $service->restore();
        toast('Service Restored!', 'success');
        return redirect()->back();
    }
    public function onlyTrashed()
    {
        $services = Service::onlyTrashed()->get();
        return view('admin.service.trashed', compact('services'));
    }
    public function permanent(Request $request, $id)
    {
        Service::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = " An Service deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        toast('Permanently Deleted Succesfully!', 'success');
        return redirect()->back();
    }
    public function delete(Request $request, $id)
    {
        $service = Service::find($id);
        $service->delete();
        $log = new Log();
        $log->action = " An Service deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        toast('Permanently Deleted Succesfully!', 'success');
        return redirect()->back();
    }
}
