@extends('layouts.app')@section('content')
<div class="mb-6"><h1 class="text-2xl lg:text-[28px] font-extrabold tracking-tight text-slate-900">Reports</h1>
<p class="text-slate-500 text-sm mt-1">Hospital performance and activity overview.</p></div>
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5 mb-6">
@foreach([['Patients',$patients,'from-blue-500 to-cyan-500'],['Doctors',$doctors,'from-teal-500 to-emerald-500'],['Appointments',$appointments,'from-violet-500 to-purple-500'],['Revenue collected','$'.number_format($revenue/100,2),'from-amber-500 to-orange-500'],['Outstanding','$'.number_format($outstanding/100,2),'from-rose-500 to-red-500'],['Pending lab tests',$labPending,'from-indigo-500 to-blue-500']] as [$l,$v,$g])
<div class="card p-5 hover:-translate-y-0.5 transition"><div class="h-1.5 w-10 rounded-full bg-gradient-to-r {{ $g }} mb-4"></div>
<div class="text-[13px] font-medium text-slate-500">{{ $l }}</div><div class="text-[28px] leading-8 font-extrabold tracking-tight text-slate-900 mt-1">{{ $v }}</div></div>@endforeach</div>
<div class="grid lg:grid-cols-2 gap-5 lg:gap-6">
 <div class="card p-6"><h2 class="font-bold text-slate-900">Low stock items</h2><p class="text-xs text-slate-400 mt-0.5 mb-4">Needs restocking soon</p>
 @forelse($lowStock as $i)<div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0 text-sm"><span class="font-medium text-slate-700">{{ $i->name }}</span><span class="badge bg-red-50 text-red-700 ring-1 ring-red-200">{{ $i->quantity }} {{ $i->unit }}</span></div>
 @empty<div class="text-center py-8 text-sm text-slate-400">All items are well stocked.</div>@endforelse</div>
 <div class="card p-6"><h2 class="font-bold text-slate-900">Recent activity</h2><p class="text-xs text-slate-400 mt-0.5 mb-4">Audit log</p>
 @forelse($audit as $a)<div class="flex gap-3 py-2.5 border-b border-slate-100 last:border-0 text-sm">
  <div class="w-8 h-8 rounded-full bg-slate-100 grid place-items-center flex-none text-slate-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
  <div class="min-w-0"><div class="font-medium text-slate-700 capitalize">{{ $a->action }} {{ $a->model_type }} #{{ $a->model_id }}</div><div class="text-xs text-slate-400">{{ $a->created_at }}</div></div></div>
 @empty<div class="text-center py-8 text-sm text-slate-400">No activity yet.</div>@endforelse</div>
</div>@endsection
