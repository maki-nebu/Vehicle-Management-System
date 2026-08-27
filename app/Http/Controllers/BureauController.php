<?php
namespace App\Http\Controllers;
use App\Models\Bureau;
use Illuminate\Http\Request;

class BureauController extends Controller {
    public function index(){ $bureaus = Bureau::paginate(15); return view('bureaus.index', compact('bureaus')); }
    public function create(){ return view('bureaus.create'); }
    public function store(Request $r){
        $r->validate(['name'=>'required']);
        Bureau::create($r->only('name','code','address'));
        return redirect()->route('bureaus.index')->with('success','Bureau created.');
    }
    public function edit(Bureau $bureau){ return view('bureaus.edit', compact('bureau')); }
    public function update(Request $r, Bureau $bureau){
        $bureau->update($r->only('name','code','address'));
        return redirect()->route('bureaus.index')->with('success','Updated.');
    }
    public function destroy(Bureau $bureau){ $bureau->delete(); return back()->with('success','Deleted.'); }
}
