<?php
namespace App\Http\Controllers;
use App\Models\{User,Institution};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController {
 public function index(Request $r){abort_unless($r->user()->role==='admin',403);$users=User::with('institution')->orderBy('name')->get();$institutions=Institution::orderBy('name')->get();return view('users.index',compact('users','institutions'));}
 public function store(Request $r){abort_unless($r->user()->role==='admin',403);$data=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','password'=>'required|string|min:12','role'=>['required',Rule::in(['admin','coordinator','representative'])],'institution_id'=>'nullable|exists:institutions,id']);if($data['role']==='representative' && empty($data['institution_id']))return back()->withErrors(['institution_id'=>'Selecciona la institución del representante.']);User::create($data);return back()->with('ok','Usuario creado.');}
 public function toggle(Request $r,User $user){abort_unless($r->user()->role==='admin',403);abort_if($user->id===$r->user()->id,422,'No puedes desactivar tu propia cuenta.');$user->update(['active'=>!$user->active]);return back()->with('ok','Estado del usuario actualizado.');}
 public function password(Request $r){$data=$r->validate(['current_password'=>'required|current_password','password'=>'required|string|min:12|confirmed']);$r->user()->update(['password'=>$data['password']]);return back()->with('ok','Contraseña actualizada.');}
}
