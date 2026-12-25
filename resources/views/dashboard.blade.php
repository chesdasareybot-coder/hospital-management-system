@extends('layouts.app')@section('content')
<h1 class="text-3xl font-bold text-[#0b2a5b]">Dashboard</h1><p class="text-slate-500 mb-6">Today at a glance — {{ now()->format('d M Y') }}</p>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
@foreach($stats as $label=>$value)<div class="bg-white rounded-2xl shadow-sm p-5 border-t-4 {{ $loop->odd?'border-red-600':'border-[#0b2a5b]' }}">
<div class="text-sm text-slate-500">{{ $label }}</div><div class="text-3xl font-bold mt-1">{{ $label==='Revenue'?'$'.number_format($value/100,2):$value }}</div></div>@endforeach</div>
<div class="grid lg:grid-cols-3 gap-6"><div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
<h2 class="font-bold text-lg mb-4">Upcoming appointments</h2>
@forelse($upcoming as $a)<div class="flex justify-between border-b py-3"><div><b>{{ $a->patient->name }}</b><div class="text-sm text-slate-500">Dr. {{ $a->doctor->name }} · {{ $a->reason }}</div></div>
<div class="text-right text-sm">{{ $a->scheduled_at->format('d M H:i') }}<div><span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs">{{ $a->status }}</span></div></div></div>
@empty<p class="text-slate-500">No upcoming appointments.</p>@endforelse</div>
<div class="bg-white rounded-2xl shadow-sm p-6"><h2 class="font-bold text-lg mb-4">Appointments by status</h2>
@forelse($byStatus as $s=>$c)<div class="mb-3"><div class="flex justify-between text-sm"><span class="capitalize">{{ str_replace('_',' ',$s) }}</span><b>{{ $c }}</b></div>
<div class="h-2 bg-slate-200 rounded"><div class="h-2 bg-red-600 rounded" style="width:{{ max(5,$c/max(1,$byStatus->max())*100) }}%"></div></div></div>@empty<p>None yet.</p>@endforelse</div></div>
@endsection
