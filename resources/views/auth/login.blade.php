@extends('layouts.app')
@section('title','Iniciar sesión')
@section('content')
<div class="login-identities">
<img src="{{ asset('images/institucional/dideco-color.png') }}" class="login-dideco" alt="Municipalidad de Puerto Montt - DIDECO">
<div class="login-oln"><img src="{{ asset('images/institucional/oln-puerto-montt.png') }}" alt="Oficina Local de la Niñez de Puerto Montt"></div>
</div>
<div class="login-rule"></div>
<h1>Calendario Colaborativo MAIC</h1>
<p class="muted">Promoción territorial y coordinación interinstitucional · Puerto Montt</p>
<p>Accede con tu cuenta institucional autorizada.</p>
<form method="POST" action="{{ route('login.post') }}" class="stack">
@csrf
<label>Correo institucional<input required type="email" name="email" value="{{ old('email') }}" autocomplete="username"></label>
<label>Contraseña<input required type="password" name="password" autocomplete="current-password"></label>
<button class="button" type="submit">Ingresar al calendario</button>
</form>
<p class="muted tiny login-note">Uso exclusivo para representantes autorizados. No registrar antecedentes personales de niños, niñas, adolescentes ni familias.</p>
@endsection
