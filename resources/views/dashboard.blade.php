@extends('layouts.app')
@section('title','Panel principal')
@section('content')
<div class="heading"><div><h1>Resumen de promoción territorial</h1><p class="muted">Programación compartida · {{ now()->translatedFormat('F Y') }}</p></div><a class="button button-outline" href="{{ route('calendar') }}">Ver calendario mensual</a></div>
<section class="institutional-banner" aria-label="Identidad institucional">
<div class="institutional-banner-copy"><span class="institutional-kicker">DIDECO · Oficina Local de la Niñez</span><strong>Calendario Colaborativo de Promoción Territorial</strong><span>Coordinación y planificación de actividades de la MAIC de Puerto Montt</span></div>
<div class="institutional-banner-logos"><img src="{{ asset('images/institucional/dideco-color.png') }}" alt="Municipalidad de Puerto Montt y DIDECO"><img src="{{ asset('images/institucional/oln-puerto-montt.png') }}" alt="Oficina Local de la Niñez Puerto Montt"></div>
</section>
<div class="metrics">
@foreach(['institutions'=>'Instituciones registradas','active_institutions'=>'Instituciones con actividades','activities'=>'Actividades del mes','articulated'=>'Actividades articuladas','maic'=>'Origen MAIC','territories'=>'Sectores cubiertos'] as $key=>$name)
<div class="metric"><div class="metric-num">{{ $stats[$key] }}</div><div class="muted">{{ $name }}</div></div>
@endforeach</div>
<div class="two-col"><section class="panel"><h2>Próximas actividades</h2><table class="data-table"><thead><tr><th>Actividad</th><th>Fecha</th><th>Institución</th></tr></thead><tbody>@forelse($upcoming as $a)<tr><td><a href="{{ route('activities.show',$a) }}">{{ $a->title }}</a><small class="muted">{{ $a->sector }}</small></td><td>{{ $a->starts_at->format('d/m/Y H:i') }}</td><td>{{ $a->institution->acronym ?? $a->institution->name }}</td></tr>@empty<tr><td colspan="3">No hay actividades próximas.</td></tr>@endforelse</tbody></table></section>
<section class="panel"><h2>Estado de las actividades</h2>@foreach(['propuesta','confirmada','realizada','reprogramada','suspendida'] as $status)<div class="status-row"><span class="status {{ $status }}">{{ ucfirst($status) }}</span><strong>{{ $byStatus[$status] ?? 0 }}</strong></div>@endforeach<p class="muted tiny">Los indicadores se calculan con los datos efectivamente registrados. El sistema permite revisar cobertura territorial, coordinación y evolución de estados.</p></section></div>
@endsection
