<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:faq_access', ['only' => ['index', 'show']]);
        $this->middleware('permission:faq_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:faq_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:faq_delete', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        try {
            $faqs = Faq::orderByDesc('updated_at')->get();
            return view('admin.faq.index', compact('faqs'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function create()
    {
        try {
            return view('admin.faq.create');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function store(Request $request)
    {
        try {
            $this->validate($request, [
                'answer' => 'required',
                'question' => 'required',
            ]);

            $faq = Faq::create([
                'answer' => $request->answer,
                'question' => $request->question,
            ]);
            $faq->save();

            $log = new Log();
            $log->action = "A New Faq Created";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->route('admin.faqs')->with('successMsg', 'Faq Successfully Saved!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function edit($id)
    {
        try {
            $faq = Faq::find($id);
            return view('admin.faq.edit', compact('faq'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        try {
            $faq = Faq::find($id);

            $faq->answer = $request->answer;
            $faq->question = $request->question;
            $faq->save();

            $log = new Log();
            $log->action = "A faq information updated";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->route('admin.faqs')->with('successMsg', 'Faq Updated!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
        $this->validate($request, [
            'answer' => 'required',
            'question' => 'required',
        ]);
    }
    public function restore(int $id)
    {
        try {
            $faq = Faq::onlyTrashed()->findOrFail($id);
            $faq->restore();
            return redirect()->back()->with('successMsg', 'Faq Restored!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function onlyTrashed()
    {
        try {
            $faqs = Faq::onlyTrashed()->get();
            return view('admin.faq.trashed', compact('faqs'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function permanent(Request $request, $id)
    {
        try {
            Faq::onlyTrashed()->find($id)->forceDelete();
            $log = new Log();
            $log->action = " A Faq deleted";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->back()->with('successMsg', 'Permanently Deleted Succesfully!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
    public function delete(Request $request, $id)
    {
        try {
            $faq = Faq::find($id);
            $faq->delete();
            $log = new Log();
            $log->action = "A Faq deleted";
            $log->user_id = Auth::user()->id;
            $log->save();
            return redirect()->back()->with('successMsg', 'Deleted Succesfully!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
}
