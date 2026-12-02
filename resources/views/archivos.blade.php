@extends('layout')
@section('content')
<h1>Comprobantes</h1><div class="card">@forelse($files as $f) @if(!str_starts_with(basename($f),'.'))<p><a target="_blank" href="/archivos/{{ basename($f) }}">{{ basename($f) }}</a></p>@endif @empty<p>No hay archivos.</p>@endforelse</div>
@endsection