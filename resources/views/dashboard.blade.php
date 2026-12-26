@extends('layouts.app')@section('content')
@php
$meta=['Patients'=>['from-blue-500 to-cyan-500','M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 015-3.87M12 12a4 4 0 100-8 4 4 0 000 8z'],
'Doctors'=>['from-teal-500 to-emerald-500','M12 4v16m8-8H4'],
'Appointments'=>['from-violet-500 to-purple-500','M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
'Revenue'=>['from-amber-500 to-orange-500','M12 8c-2.2 0-4 1-4 2.5S9.8 13 12 13s4 1 4 2.5S14.2 18 12 18m0-13v2m0 9v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z']];
$badge=['scheduled'=>'bg-blue-50 text-blue-700 ring-1 ring-blue-200','confirmed'=>'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200','completed'=>'bg-slate-100 text-slate-600 ring-1 ring-slate-200','cancelled'=>'bg-red-50 text-red-700 ring-1 ring-red-200'];
@endphp
<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
 <div><h1 class="text-2xl lg:text-[28px] font-extrabold tracking-tight text-slate-900">Good {{ now()->hour<12?'morning':(now()->hour<18?'afternoon':'evening') }}, {{ explode(' ',auth()->user()->name)[0] }}</h1>
 <p class="text-slate-500 text-sm mt-1">Here is what is happening at your hospital today — {{ now()->format('d M Y') }}.</p></div>
 <a href="{{ route('appointments.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>New appointment</a>
</div>
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5 mb-6">
@foreach($stats as $label=>$value)@php $m=$meta[$label]??$meta['Patients']; @endphp
 <div class="card p-5 hover:shadow-card hover:-translate-y-0.5 transition">
  <div class="flex items-start justify-between">
   <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $m[0] }} text-white grid place-items-center shadow-md">
    <svg class="w-5.5 h-5.5 w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $m[1] }}"/></svg></div>
   <span class="badge bg-emerald-50 text-emerald-700">▲ Live</span></div>
  <div class="mt-4 text-[13px] font-medium text-slate-500">{{ $label }}</div>
  <div class="text-[28px] leading-8 font-extrabold tracking-tight text-slate-900">{{ $label==='Revenue'?'$'.number_format($value/100,2):number_format($value) }}</div>
 </div>@endforeach
</div>
<div class="grid lg:grid-cols-3 gap-5 lg:gap-6">
 <div class="lg:col-span-2 card">
  <div class="flex items-center justify-between px-6 pt-5 pb-3"><div><h2 class="font-bold text-slate-900">Upcoming appointments</h2><p class="text-xs text-slate-400 mt-0.5">Next scheduled visits</p></div>
  <a href="{{ route('appointments.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-600">View all →</a></div>
  <div class="px-3 pb-3">
  @forelse($upcoming as $a)
   <div class="flex items-center gap-3.5 px-3 py-3 rounded-xl hover:bg-slate-50 transition">
    <div class="w-10 h-10 rounded-full bg-navy-50 text-navy-700 grid place-items-center font-bold text-xs ring-1 ring-navy-100">{{ collect(explode(' ',$a->patient->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->implode('') }}</div>
    <div class="flex-1 min-w-0"><div class="font-semibold text-sm text-slate-900 truncate">{{ $a->patient->name }}</div>
     <div class="text-xs text-slate-500 truncate">Dr. {{ $a->doctor->name }} · {{ $a->reason }}</div></div>
    <div class="text-right"><div class="text-sm font-semibold text-slate-800">{{ $a->scheduled_at->format('d M') }}</div><div class="text-xs text-slate-400">{{ $a->scheduled_at->format('H:i') }}</div></div>
    <span class="badge {{ $badge[$a->status]??'bg-slate-100 text-slate-600' }} hidden sm:inline-flex">{{ $a->status }}</span>
   </div>
  @empty<div class="text-center py-10 text-slate-400 text-sm">No upcoming appointments.</div>@endforelse
  </div>
 </div>
 <div class="card p-6">
  <h2 class="font-bold text-slate-900">Appointments by status</h2><p class="text-xs text-slate-400 mt-0.5 mb-4">Current distribution</p>
  <div class="relative h-52"><canvas id="statusChart"></canvas></div>
  <div class="mt-4 space-y-2">
  @forelse($byStatus as $s=>$c)<div class="flex items-center justify-between text-sm"><span class="badge {{ $badge[$s]??'bg-slate-100 text-slate-600' }}">{{ str_replace('_',' ',$s) }}</span><b class="text-slate-800">{{ $c }}</b></div>
  @empty<p class="text-sm text-slate-400">None yet.</p>@endforelse</div>
 </div>
</div>
@endsection
@push('scripts')<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('statusChart'),{type:'doughnut',data:{labels:@json($byStatus->keys()->map(fn($s)=>ucfirst(str_replace('_',' ',$s)))),datasets:[{data:@json($byStatus->values()),backgroundColor:['#2563eb','#0d9488','#94a3b8','#f59e0b','#ef4444','#8b5cf6'],borderWidth:3,borderColor:'#fff'}]},options:{maintainAspectRatio:false,cutout:'68%',plugins:{legend:{display:false}}}})</script>@endpush
