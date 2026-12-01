<!doctype html>
<html lang="es-CL">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Calendario MAIC') | Puerto Montt</title>
<link rel="stylesheet" href="{{ asset('css/maic.css') }}">
@stack('head')
</head>
<body>
@if(auth()->check())
<div class="shell">
<aside class="sidebar">
<div class="brand identity-sidebar">
<img class="dideco-sidebar-logo" src="{{ asset('images/institucional/dideco-blanco.png') }}" alt="Municipalidad de Puerto Montt, DIDECO">
<div class="oln-sidebar-wrap"><img class="oln-sidebar-logo" src="{{ asset('images/institucional/oln-puerto-montt.png') }}" alt="Oficina Local de la Niñez Puerto Montt"></div>
<div class="brand-heading"><b>Calendario MAIC</b><small>Promoción territorial · Puerto Montt</small></div>
</div>
<nav aria-label="Menú principal">
<a class="{{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}">▦ &nbsp; Panel principal</a>
<a class="{{ request()->routeIs('calendar')?'active':'' }}" href="{{ route('calendar') }}">▣ &nbsp; Calendario</a>
<a class="{{ request()->routeIs('activities.*')?'active':'' }}" href="{{ route('activities.index') }}">☷ &nbsp; Actividades</a>
@if(auth()->user()->canManageAll())<a href="{{ route('institutions.index') }}">▤ &nbsp; Instituciones</a>@endif
@if(auth()->user()->role==='admin')<a href="{{ route('users.index') }}">♙ &nbsp; Usuarios</a>@endif
</nav>
<div class="nav-foot"><small>Sesión: {{ auth()->user()->name }}</small><small>{{ auth()->user()->institution?->acronym ?? 'Coordinación MAIC' }} · {{ __('roles.'.auth()->user()->role) }}</small><form method="post" action="{{ route('logout') }}">@csrf<button class="button button-outline" type="submit">Cerrar sesión</button></form></div>
</aside>
<main class="main"><header class="topbar">
<div><strong>@yield('title','Panel principal')</strong><span>Promoción territorial y articulación interinstitucional</span></div>
<div class="topbar-actions"><span class="header-institution">DIDECO · OLN Puerto Montt</span><a class="button" href="{{ route('activities.create') }}">+ Nueva actividad</a></div>
</header><div class="content">
@else
<div class="login-page"><div class="login-box">
@endif
@if(session('ok'))<div class="notice success">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="notice error"><strong>Revisa los siguientes datos:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
@if(auth()->check())</div></main></div>@else</div></div>@endif
@stack('scripts')
</body></html>
