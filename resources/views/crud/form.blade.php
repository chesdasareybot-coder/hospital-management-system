@extends('layouts.app')@section('content')
<div class="mb-6"><a href="{{ route($routeName.'.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-600">← Back to {{ $title }}</a>
<h1 class="text-2xl lg:text-[28px] font-extrabold tracking-tight text-slate-900 mt-2">{{ $item?'Edit':'Add new' }} — {{ $title }}</h1>
<p class="text-slate-500 text-sm mt-1">Fields marked <span class="text-red-500 font-bold">*</span> are required.</p></div>
<form method="post" action="{{ $item?route($routeName.'.update',$item):route($routeName.'.store') }}" class="card p-6 lg:p-8 grid md:grid-cols-2 gap-5 max-w-4xl">
@csrf @if($item)@method('PUT')@endif
@foreach($fields as $f)@php $val=old($f['name'],$item?data_get($item,$f['name']):'');
 if($f['type']==='money'&&$item)$val=number_format($val/100,2,'.','');
 if($val instanceof \DateTimeInterface)$val=$f['type']==='datetime-local'?$val->format('Y-m-d\TH:i'):$val->format('Y-m-d'); @endphp
<div class="{{ $f['type']==='textarea'?'md:col-span-2':'' }}">
 <label class="block text-sm font-semibold text-slate-700 mb-1.5">{{ $f['label'] }}@if($f['required']??false) <span class="text-red-500">*</span>@endif</label>
 @if($f['type']==='textarea')<textarea name="{{ $f['name'] }}" rows="3" class="input">{{ $val }}</textarea>
 @elseif($f['type']==='select')<select name="{{ $f['name'] }}" class="input"><option value="">— Select —</option>
 @foreach($f['options'] as $k=>$label)<option value="{{ $k }}" @selected((string)$val===(string)$k)>{{ $label }}</option>@endforeach</select>
 @else<input name="{{ $f['name'] }}" type="{{ $f['type']==='money'?'number':$f['type'] }}" step="{{ $f['type']==='money'?'0.01':'any' }}" value="{{ $val }}" class="input">@endif</div>@endforeach
@if($routeName==='billing'&&!$item)
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Service / item <span class="text-red-500">*</span></label><input name="description" required class="input" placeholder="Consultation"></div>
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Quantity <span class="text-red-500">*</span></label><input name="quantity" type="number" min="1" value="1" required class="input"></div>
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Unit price ($) <span class="text-red-500">*</span></label><input name="unit_price" type="number" step="0.01" min="0" required class="input"></div>@endif
@if($routeName==='prescriptions'&&!$item)
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Medication</label><input name="medication_name" class="input" placeholder="Paracetamol 500mg"></div>
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Dosage</label><input name="dosage" class="input" placeholder="1 tablet"></div>
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Frequency</label><input name="frequency" class="input" placeholder="3 times daily"></div>
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Duration (days)</label><input name="duration_days" type="number" value="7" class="input"></div>
<div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Quantity</label><input name="quantity" type="number" value="21" class="input"></div>@endif
<div class="md:col-span-2 flex flex-wrap gap-3 pt-2 border-t border-slate-100">
 <button class="btn btn-primary !px-7 !py-3">{{ $item?'Save changes':'Create record' }}</button>
 <a href="{{ route($routeName.'.index') }}" class="btn btn-ghost !px-7 !py-3">Cancel</a></div></form>@endsection
