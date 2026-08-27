<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyComplaintController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $complaints = Complaint::with('replies')
            ->where('complainer_id', $user->id)
            ->where('complainer_type', get_class($user))
            ->latest()
            ->paginate(10);

        return view('admin.my_complaints.index', compact('complaints'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'priority' => 'required',
        ]);

        $user = auth()->user();

        Complaint::create([
            'complainer_id' => $user->id,
            'complainer_type' => get_class($user),
            'department_id' => null,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'status' => 'pending',
            'company_name' => $user->company_name,
        ]);

        return redirect()->back()->with('success', 'Complaint submitted successfully');
    }
}
