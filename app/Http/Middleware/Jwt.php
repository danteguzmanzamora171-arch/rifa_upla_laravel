<?php
namespace App\Http\Middleware;
use Firebase\JWT\JWT as Token;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Cache;
class Jwt {public function handle($request,\Closure $next){try{$secret=env('JWT_SECRET');if(strlen((string)$secret)<32)throw new \RuntimeException();$claims=Token::decode((string)$request->bearerToken(),new Key($secret,'HS256'));if($claims->iss!=='rifa-upla' || $claims->sub!=='1' || Cache::has('revoked:'.$claims->jti))throw new \RuntimeException();$request->attributes->set('jwt',$claims);}catch(\Throwable $e){return response()->json(['error'=>'Token inválido o vencido'],401);}return $next($request);}}
