@extends('layouts.app')
@section('title','Instituciones')
@section('content')
<h1>Instituciones de la MAIC</h1><div class="panel"><table class="data-table"><thead><tr><th>Institución</th><th>Sigla</th><th>Usuarios</th><th>Actividades</th></tr></thead><tbody>@foreach($institutions as $i)<tr><td>{{ $i->name }}</td><td>{{ $i->acronym }}</td><td>{{ $i->users_count }}</td><td>{{ $i->activities_count }}</td></tr>@endforeach</tbody></table></div>
@if(auth()->user()->role==='admin')<div class="panel"><h2>Agregar institución</h2><form method="POST" action="{{ route('institutions.store') }}" class="filters">@csrf<label class="grow">Nombre oficial<input required name="name"></label><label>Sigla<input name="acronym"></label><button class="button" type="submit">Guardar</button></form></div>@endif
@endsection
