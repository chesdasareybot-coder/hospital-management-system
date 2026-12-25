@extends('layouts.app')@section('content')
<h1 class="text-3xl font-bold text-[#0b2a5b] mb-6">{{ $item?'Edit':'Add' }} — {{ $title }}</h1>
<form method="post" action="{{ $item?route($routeName.'.update',$item):route($routeName.'.store') }}" class="bg-white rounded-2xl shadow-sm p-6 grid md:grid-cols-2 gap-4 max-w-4xl">
@csrf @if($item)@method('PUT')@endif
@foreach($fields as $f)@php $val=old($f['name'],$item?data_get($item,$f['name']):'');
 if($f['type']==='money'&&$item)$val=number_format($val/100,2,'.','');
 if($val instanceof \DateTimeInterface)$val=$f['type']==='datetime-local'?$val->format('Y-m-d\TH:i'):$val->format('Y-m-d'); @endphp
<label class="block text-sm font-medium {{ $f['type']==='textarea'?'md:col-span-2':'' }}">{{ $f['label'] }}@if($f['required']??false) *@endif
@if($f['type']==='textarea')<textarea name="{{ $f['name'] }}" rows="3" class="mt-1 w-full border rounded-xl px-3 py-2">{{ $val }}</textarea>
@elseif($f['type']==='select')<select name="{{ $f['name'] }}" class="mt-1 w-full border rounded-xl px-3 py-2"><option value="">— Select —</option>
@foreach($f['options'] as $k=>$label)<option value="{{ $k }}" @selected((string)$val===(string)$k)>{{ $label }}</option>@endforeach</select>
@else<input name="{{ $f['name'] }}" type="{{ $f['type']==='money'?'number':$f['type'] }}" step="{{ $f['type']==='money'?'0.01':'any' }}" value="{{ $val }}" class="mt-1 w-full border rounded-xl px-3 py-2">@endif</label>@endforeach
@if($routeName==='billing'&&!$item)
<label class="block text-sm font-medium">Service / item *<input name="description" required class="mt-1 w-full border rounded-xl px-3 py-2" placeholder="Consultation"></label>
<label class="block text-sm font-medium">Quantity *<input name="quantity" type="number" min="1" value="1" required class="mt-1 w-full border rounded-xl px-3 py-2"></label>
<label class="block text-sm font-medium">Unit price ($) *<input name="unit_price" type="number" step="0.01" min="0" required class="mt-1 w-full border rounded-xl px-3 py-2"></label>@endif
@if($routeName==='prescriptions'&&!$item)
<label class="block text-sm font-medium">Medication<input name="medication_name" class="mt-1 w-full border rounded-xl px-3 py-2" placeholder="Paracetamol 500mg"></label>
<label class="block text-sm font-medium">Dosage<input name="dosage" class="mt-1 w-full border rounded-xl px-3 py-2" placeholder="1 tablet"></label>
<label class="block text-sm font-medium">Frequency<input name="frequency" class="mt-1 w-full border rounded-xl px-3 py-2" placeholder="3 times daily"></label>
<label class="block text-sm font-medium">Duration (days)<input name="duration_days" type="number" value="7" class="mt-1 w-full border rounded-xl px-3 py-2"></label>
<label class="block text-sm font-medium">Quantity<input name="quantity" type="number" value="21" class="mt-1 w-full border rounded-xl px-3 py-2"></label>@endif
<div class="md:col-span-2 flex gap-3"><button class="bg-red-600 text-white px-6 py-3 rounded-xl font-semibold">Save</button>
<a href="{{ route($routeName.'.index') }}" class="px-6 py-3 rounded-xl bg-slate-200">Cancel</a></div></form>@endsection
