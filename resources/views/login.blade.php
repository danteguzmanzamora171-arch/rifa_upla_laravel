@extends('layout')
@section('content')
<section class="card formbox"><h1>Iniciar sesión</h1><form method="post">@csrf<label>Usuario<input name="usuario" required></label><label>Contraseña<input name="contrasena" type="password" required></label><label>CAPTCHA: ¿cuánto es {{ $question }}?<input name="captcha" type="number" required></label><button>Entrar al sistema</button></form></section>
@endsection