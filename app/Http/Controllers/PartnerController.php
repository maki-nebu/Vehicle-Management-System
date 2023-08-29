<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Partner;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderByDesc('updated_at')->get();
        return view('admin.partner.index', compact('partners'));
    }
    public function create()
    {
        return view('admin.partner.create');
    }
    public function edit($id)
    {
        $partner = Partner::find($id);
        return view('admin.partner.edit', compact('partner'));
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'link' => 'required',
            'image' => 'required|mimes:jpeg,jpg,bmp,png',
        ]);
        $image = $request->file('image');
        $slug = Str::slug($request->name);

        if (isset($image)) {
            $currentDate = Carbon::now()->toDateString();
            $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            if (!file_exists('uploads/Partner')) {
                mkdir('uploads/Partner', 0777, true);
            }
            $image->move('uploads/Partner', $imagename);
        } else {
            $imagename = "default.png";
        }
        $partner = Partner::create([
            'name' => $request->name,
            'link' => $request->link,
            'image' => $imagename,
        ]);
        $partner->save();

        $log = new Log();
        $log->action = "A New Partner Created";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.partners')->with('successMsg', 'Partner Successfully Saved!');
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'link' => 'required',
        ]);
        $partner = Partner::find($id);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $slug = Str::slug($request->name);
            if (isset($image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                if (!file_exists('uploads/Partner')) {
                    mkdir('uploads/Partner', 0777, true);
                }
                $image->move('uploads/Partner', $imagename);
                $partner->image = $imagename;
            }
        }
        $partner->name = $request->name;
        $partner->link = $request->link;

        $partner->save();
        $log = new Log();
        $log->action = "A partner information updated";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->route('admin.partners')->with('successMsg', 'Partner Updated!');
    }
    public function restore(int $id)
    {
        $partner = Partner::onlyTrashed()->findOrFail($id);
        $partner->restore();
        $log = new Log();
        $log->action = "A Partner restored";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Partner Restored Succesfully!');
    }
    public function onlyTrashed()
    {
        $partners = Partner::onlyTrashed()->get();
        return view('admin.partner.trashed', compact('partners'));
    }
    public function permanent(Request $request, $id)
    {
        Partner::onlyTrashed()->find($id)->forceDelete();
        $log = new Log();
        $log->action = "A Partner deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Permanently Deleted Succesfully!');
    }
    public function delete(Request $request, $id)
    {
        $event = Partner::find($id);
        $event->delete();
        $log = new Log();
        $log->action = "A Partner deleted";
        $log->user_id = Auth::user()->id;
        $log->save();
        return redirect()->back()->with('successMsg', 'Deleted Succesfully!');
    }
}
