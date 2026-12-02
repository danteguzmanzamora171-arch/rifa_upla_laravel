<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Rifa;
class Web {
 public function login(Request $r){$a=random_int(1,12);$b=random_int(1,12);$r->session()->put('captcha',$a+$b);return view('login',['question'=>"$a + $b"]);}
 public function authenticate(Request $r){$v=$r->validate(['usuario'=>'required|string','contrasena'=>'required|string','captcha'=>'required|integer']);if((int)$v['captcha']!==$r->session()->pull('captcha') || !Auth::attempt(['name'=>$v['usuario'],'password'=>$v['contrasena']]))return back()->withErrors(['login'=>'Usuario, contraseña o CAPTCHA incorrectos.']);$r->session()->regenerate();$r->session()->put('owner',bin2hex(random_bytes(16)));return redirect('/panel');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/');}
 public function rifa(Request $r){$owner=$r->session()->get('owner');return view('rifa',['reservas'=>Rifa::read('reservas'),'ocupados'=>array_column(Rifa::read('participantes'),'numero_rifa'),'owner'=>$owner]);}
 public function reserve(Request $r){$v=$r->validate(['numero'=>'required|integer|min:1|max:100','accion'=>'required|in:agregar,quitar']);Rifa::reserve((int)$v['numero'],$v['accion'],$r->session()->get('owner'));return redirect('/rifa');}
 public function search(Request $r){$found=null;if($r->has('buscar')){$v=$r->validate(['nombre'=>'required|string','apellido'=>'required|string','ciudad'=>'required|string','categoria'=>'required|in:Grupo A,Grupo B,Grupo C']);$found=Rifa::search($v);}return view('buscar',compact('found'));}
 public function premios(){return view('premios');}
 public function upload(Request $r){$r->validate(['comprobante'=>'required|file|mimes:pdf,jpg,jpeg,png|max:5120|min:1']);$r->file('comprobante')->store('comprobantes','local');return back()->with('ok','Archivo cargado correctamente.');}
 public function files(){return view('archivos',['files'=>Storage::disk('local')->files('comprobantes')]);}
 public function file($name){abort_unless(preg_match('/^[a-zA-Z0-9]+\.(pdf|jpg|jpeg|png)$/',$name),404);$disk=Storage::disk('local');abort_unless($disk->exists('comprobantes/'.$name),404);return response()->file($disk->path('comprobantes/'.$name),['X-Content-Type-Options'=>'nosniff']);}
}
