<?php
namespace App\Http\Controllers;
use App\Models\Institution;
use Illuminate\Http\Request;
class InstitutionController {
 public function index(Request $r){abort_unless($r->user()->canManageAll(),403);$institutions=Institution::withCount(['users','activities'])->orderBy('name')->get();return view('institutions.index',compact('institutions'));}
 public function store(Request $r){abort_unless($r->user()->role==='admin',403);$data=$r->validate(['name'=>'required|string|max:255|unique:institutions,name','acronym'=>'nullable|string|max:50']);Institution::create($data);return back()->with('ok','Institución registrada.');}
}
