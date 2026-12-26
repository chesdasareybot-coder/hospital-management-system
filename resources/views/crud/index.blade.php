@extends('layouts.app')@section('content')
@php $badge=['scheduled'=>'bg-blue-50 text-blue-700 ring-1 ring-blue-200','confirmed'=>'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200','completed'=>'bg-slate-100 text-slate-600 ring-1 ring-slate-200','cancelled'=>'bg-red-50 text-red-700 ring-1 ring-red-200','paid'=>'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200','partial'=>'bg-amber-50 text-amber-700 ring-1 ring-amber-200','unpaid'=>'bg-red-50 text-red-700 ring-1 ring-red-200','pending'=>'bg-amber-50 text-amber-700 ring-1 ring-amber-200','active'=>'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200','inactive'=>'bg-slate-100 text-slate-600 ring-1 ring-slate-200','male'=>'bg-blue-50 text-blue-700 ring-1 ring-blue-200','female'=>'bg-pink-50 text-pink-700 ring-1 ring-pink-200']; @endphp
<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
 <div><h1 class="text-2xl lg:text-[28px] font-extrabold tracking-tight text-slate-900">{{ $title }}</h1>
 <p class="text-slate-500 text-sm mt-1">{{ $items->total() }} record{{ $items->total()===1?'':'s' }} · manage and track below</p></div>
 <a href="{{ route($routeName.'.create') }}" class="btn btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>Add new</a>
</div>
<div class="card overflow-hidden">
 <form class="flex flex-wrap gap-2.5 p-4 border-b border-slate-100 bg-slate-50/60">
  <div class="relative flex-1 min-w-[220px] max-w-sm">
   <svg class="w-[18px] h-[18px] absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/></svg>
   <input name="q" value="{{ $q }}" placeholder="Search {{ strtolower($title) }}…" class="input !pl-10 !bg-white"></div>
  <button class="btn btn-navy">Search</button>
  @if($q)<a href="{{ route($routeName.'.index') }}" class="btn btn-ghost">Clear</a>@endif
 </form>
 <div class="overflow-x-auto"><table class="w-full text-sm">
  <thead><tr class="bg-slate-50/80 border-b border-slate-200">
   @foreach($columns as $c)<th class="text-left px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $c[1] }}</th>@endforeach
   <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th></tr></thead>
  <tbody class="divide-y divide-slate-100">
  @forelse($items as $item)<tr class="hover:bg-teal-50/40 transition">
   @foreach($columns as $c)@php $v=data_get($item,$c[0]); $isStatus=is_string($v)&&isset($badge[strtolower($v)]); @endphp
   <td class="px-5 py-3.5 {{ $loop->first?'font-semibold text-slate-900':'text-slate-600' }}">
    @if(($c[2]??'')==='money')<span class="font-semibold text-slate-900">${{ number_format($v/100,2) }}</span>
    @elseif($isStatus)<span class="badge {{ $badge[strtolower($v)] }}">{{ str_replace('_',' ',$v) }}</span>
    @elseif($v instanceof \DateTimeInterface){{ $v->format('d M Y · H:i') }}
    @else{{ $v ?? '—' }}@endif</td>@endforeach
   <td class="px-5 py-3.5 whitespace-nowrap text-right">
    <a title="View" class="inline-grid place-items-center w-8 h-8 rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-700 transition" href="{{ route($routeName.'.show',$item) }}"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></a>
    <a title="Edit" class="inline-grid place-items-center w-8 h-8 rounded-lg text-slate-500 hover:bg-teal-50 hover:text-teal-700 transition" href="{{ route($routeName.'.edit',$item) }}"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.1 2.1 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a>
    <form method="post" action="{{ route($routeName.'.destroy',$item) }}" class="inline" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button title="Delete" class="inline-grid place-items-center w-8 h-8 rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 transition"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6"/></svg></button></form>
   </td></tr>
  @empty<tr><td colspan="99" class="px-5 py-14 text-center">
   <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-100 grid place-items-center text-slate-400 mb-3"><svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/></svg></div>
   <div class="font-semibold text-slate-700">No records found</div><div class="text-sm text-slate-400 mt-1">Try a different search, or add a new record.</div></td></tr>@endforelse
  </tbody></table></div>
</div>
<div class="mt-5">{{ $items->links() }}</div>@endsection
