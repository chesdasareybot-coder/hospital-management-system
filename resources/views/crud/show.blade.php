@extends('layouts.app')@section('content')
<div class="flex justify-between items-center mb-6"><h1 class="text-3xl font-bold text-[#0b2a5b]">{{ $title }} #{{ $item->id }}</h1>
<a href="{{ route($routeName.'.edit',$item) }}" class="bg-[#0b2a5b] text-white px-4 py-2 rounded-xl">Edit</a></div>
<div class="bg-white rounded-2xl shadow-sm p-6 max-w-4xl"><dl class="grid md:grid-cols-2 gap-4">
@foreach($columns as $c)@php $v=data_get($item,$c[0]); @endphp<div><dt class="text-sm text-slate-500">{{ $c[1] }}</dt>
<dd class="font-medium">{{ ($c[2]??'')==='money'?'$'.number_format($v/100,2):($v instanceof \DateTimeInterface?$v->format('d M Y H:i'):$v) }}</dd></div>@endforeach</dl>
@if($routeName==='billing')<h2 class="font-bold mt-8 mb-3">Items</h2>
@foreach($item->items as $i)<div class="flex justify-between border-b py-2"><span>{{ $i->description }} × {{ $i->quantity }}</span><b>${{ number_format($i->amount_cents/100,2) }}</b></div>@endforeach
<h2 class="font-bold mt-6 mb-3">Record payment</h2>
<form method="post" action="{{ route('billing.pay',$item) }}" class="flex flex-wrap gap-2">@csrf
<input name="amount" type="number" step="0.01" min="0.01" required placeholder="Amount $" class="border rounded-xl px-3 py-2">
<select name="method" class="border rounded-xl px-3 py-2"><option>cash</option><option>card</option><option>bank transfer</option><option>KHQR</option></select>
<button class="bg-red-600 text-white px-4 rounded-xl">Pay</button></form>
@foreach($item->payments as $p)<div class="text-sm text-slate-600 mt-2">{{ $p->paid_at }} — ${{ number_format($p->amount_cents/100,2) }} ({{ $p->method }})</div>@endforeach @endif
@if($routeName==='prescriptions')<h2 class="font-bold mt-8 mb-3">Medicines</h2>
@forelse($item->items as $i)<div class="border-b py-2"><b>{{ $i->medication_name }}</b> — {{ $i->dosage }}, {{ $i->frequency }}, {{ $i->duration_days }} days (qty {{ $i->quantity }})</div>@empty<p>No items.</p>@endforelse @endif
@if($routeName==='inventory')<h2 class="font-bold mt-8 mb-3">Adjust stock</h2>
<form method="post" action="{{ route('inventory.adjust',$item) }}" class="flex flex-wrap gap-2">@csrf
<input name="change" type="number" required placeholder="+10 or -5" class="border rounded-xl px-3 py-2">
<input name="reason" required placeholder="Reason" class="border rounded-xl px-3 py-2">
<button class="bg-red-600 text-white px-4 rounded-xl">Adjust</button></form>@endif
</div>@endsection
