@extends('layouts.app')@section('content')
<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
 <div><a href="{{ route($routeName.'.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-600">← Back to {{ $title }}</a>
 <h1 class="text-2xl lg:text-[28px] font-extrabold tracking-tight text-slate-900 mt-2">{{ $title }} <span class="text-slate-400 font-bold">#{{ $item->id }}</span></h1></div>
 <a href="{{ route($routeName.'.edit',$item) }}" class="btn btn-navy"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.1 2.1 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit record</a></div>
<div class="card p-6 lg:p-8 max-w-4xl">
 <dl class="grid sm:grid-cols-2 gap-x-8 gap-y-5">
 @foreach($columns as $c)@php $v=data_get($item,$c[0]); @endphp
 <div class="border-b border-slate-100 pb-4"><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $c[1] }}</dt>
 <dd class="font-semibold text-slate-900 mt-1">{{ ($c[2]??'')==='money'?'$'.number_format($v/100,2):($v instanceof \DateTimeInterface?$v->format('d M Y · H:i'):($v ?? '—')) }}</dd></div>@endforeach</dl>
@if($routeName==='billing')
 <h2 class="font-bold text-slate-900 mt-8 mb-3">Invoice items</h2>
 <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
 @foreach($item->items as $i)<div class="flex justify-between px-4 py-3 text-sm bg-white"><span class="text-slate-600">{{ $i->description }} <span class="text-slate-400">× {{ $i->quantity }}</span></span><b class="text-slate-900">${{ number_format($i->amount_cents/100,2) }}</b></div>@endforeach</div>
 <h2 class="font-bold text-slate-900 mt-7 mb-3">Record payment</h2>
 <form method="post" action="{{ route('billing.pay',$item) }}" class="flex flex-wrap gap-2.5">@csrf
 <input name="amount" type="number" step="0.01" min="0.01" required placeholder="Amount $" class="input !w-40">
 <select name="method" class="input !w-44"><option>cash</option><option>card</option><option>bank transfer</option><option>KHQR</option></select>
 <button class="btn btn-primary">Record payment</button></form>
 @foreach($item->payments as $p)<div class="flex items-center gap-2 text-sm text-slate-600 mt-3"><span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">Paid</span>{{ $p->paid_at }} — <b class="text-slate-900">${{ number_format($p->amount_cents/100,2) }}</b> ({{ $p->method }})</div>@endforeach
@endif
@if($routeName==='prescriptions')
 <h2 class="font-bold text-slate-900 mt-8 mb-3">Medicines</h2>
 <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
 @forelse($item->items as $i)<div class="px-4 py-3 text-sm"><b class="text-slate-900">{{ $i->medication_name }}</b><span class="text-slate-500"> — {{ $i->dosage }}, {{ $i->frequency }}, {{ $i->duration_days }} days (qty {{ $i->quantity }})</span></div>
 @empty<div class="px-4 py-6 text-sm text-slate-400 text-center">No items.</div>@endforelse</div>
@endif
@if($routeName==='inventory')
 <h2 class="font-bold text-slate-900 mt-8 mb-3">Adjust stock</h2>
 <form method="post" action="{{ route('inventory.adjust',$item) }}" class="flex flex-wrap gap-2.5">@csrf
 <input name="change" type="number" required placeholder="+10 or -5" class="input !w-36">
 <input name="reason" required placeholder="Reason" class="input !w-56">
 <button class="btn btn-primary">Adjust stock</button></form>
@endif
</div>@endsection
