<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Responsibility;
use Illuminate\Http\Request;

class ResponsibilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $responsibilities = Responsibility::latest()->paginate(15);
        return view('admin.responsibility.index', compact('responsibilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.responsibility.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:responsibilities,name',
            'description' => 'nullable|string',
        ]);

        Responsibility::create($validated);

        return redirect()->route('admin.responsibility.index')
            ->with('success', 'Responsibility created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Responsibility $responsibility)
    {
        return view('admin.responsibility.show', compact('responsibility'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Responsibility $responsibility)
    {
        return view('admin.responsibility.edit', compact('responsibility'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Responsibility $responsibility)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:responsibilities,name,' . $responsibility->id,
            'description' => 'nullable|string',
        ]);

        $responsibility->update($validated);

        return redirect()->route('admin.responsibility.index')
            ->with('success', 'Responsibility updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Responsibility $responsibility)
    {
        $responsibility->delete();

        return redirect()->route('admin.responsibility.index')
            ->with('success', 'Responsibility deleted successfully.');
    }
}
