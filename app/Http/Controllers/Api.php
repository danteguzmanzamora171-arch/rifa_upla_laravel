<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Firebase\JWT\JWT;
use App\Models\Rifa;
class Api {
 public function login(Request $r){$v=$r->validate(['usuario'=>'required|string','contrasena'=>'required|string']);abort_unless($v['usuario']===config('rifa.user') && password_verify($v['contrasena'],config('rifa.password_hash')),401,'Credenciales incorrectas');$secret=env('JWT_SECRET');abort_unless(strlen((string)$secret)>=32,500,'Configura JWT_SECRET');$now=time();return response()->json(['token'=>JWT::encode(['iss'=>'rifa-upla','sub'=>'1','iat'=>$now,'exp'=>$now+3600,'jti'=>bin2hex(random_bytes(16))],$secret,'HS256'),'token_type'=>'Bearer','expires_in'=>3600]);}
 public function logout(Request $r){$c=$r->attributes->get('jwt');Cache::put('revoked:'.$c->jti,true,max(1,$c->exp-time()));return response()->json(['mensaje'=>'Sesión API cerrada']);}
 public function participantes(){return response()->json(Rifa::read('participantes'));}
 public function premios(){return response()->json(Rifa::read('premios'));}
 private function fields(Request $r){$v=$r->validate(['nombre'=>'required|string|max:120','apellido'=>'required|string|max:120','numero_rifa'=>'required|integer|min:1|max:100']);$v['numero_rifa']=(int)$v['numero_rifa'];return $v;}
 public function create(Request $r){return response()->json(Rifa::participant(null,$this->fields($r)),201);}
 public function update(Request $r,$id=null){$id=$id??$r->validate(['id'=>'required|integer|min:1'])['id'];return response()->json(Rifa::participant((int)$id,$this->fields($r)));}
 public function delete(Request $r,$id=null){$id=$id??$r->validate(['id'=>'required|integer|min:1'])['id'];Rifa::participant((int)$id);return response()->json(['mensaje'=>'Participante eliminado']);}
}
