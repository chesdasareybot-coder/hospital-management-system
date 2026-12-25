@extends('layouts.app')@section('content')
<h1 class="text-3xl font-bold text-[#0b2a5b] mb-6">Reports</h1>
<div class="grid md:grid-cols-3 gap-4 mb-6">
@foreach([['Patients',$patients],['Doctors',$doctors],['Appointments',$appointments],['Revenue collected','$'.number_format($revenue/100,2)],['Outstanding','$'.number_format($outstanding/100,2)],['Pending lab tests',$labPending]] as [$l,$v])
<div class="bg-white rounded-2xl p-5 shadow-sm"><div class="text-sm text-slate-500">{{ $l }}</div><div class="text-3xl font-bold">{{ $v }}</div></div>@endforeach</div>
<div class="grid lg:grid-cols-2 gap-6"><div class="bg-white rounded-2xl p-6 shadow-sm"><h2 class="font-bold mb-3">Low stock items</h2>
@forelse($lowStock as $i)<div class="flex justify-between border-b py-2"><span>{{ $i->name }}</span><b class="text-red-600">{{ $i->quantity }} {{ $i->unit }}</b></div>@empty<p>All stocked.</p>@endforelse</div>
<div class="bg-white rounded-2xl p-6 shadow-sm"><h2 class="font-bold mb-3">Recent activity (audit log)</h2>
@forelse($audit as $a)<div class="text-sm border-b py-2">{{ $a->created_at }} — {{ $a->action }} {{ $a->model_type }} #{{ $a->model_id }}</div>@empty<p>No activity yet.</p>@endforelse</div></div>
@endsection
