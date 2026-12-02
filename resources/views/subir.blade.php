@extends('layout')
@section('content')
<h1>Subir comprobante</h1><div class="card"><form method="post" enctype="multipart/form-data">@csrf<label>PDF, JPG o PNG · máximo 5 MB<input type="file" name="comprobante" accept=".pdf,.jpg,.jpeg,.png" required></label><button>Subir</button></form></div>
@endsection