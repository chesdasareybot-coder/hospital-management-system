@extends('layouts.app')@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6"><h1 class="text-3xl font-bold text-[#0b2a5b]">{{ $title }}</h1>
<a href="{{ route($routeName.'.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-xl font-semibold">+ Add</a></div>
<form class="mb-4 flex gap-2"><input name="q" value="{{ $q }}" placeholder="Search..." class="border rounded-xl px-3 py-2 w-72 bg-white">
<button class="bg-[#0b2a5b] text-white px-4 rounded-xl">Search</button></form>
<div class="bg-white rounded-2xl shadow-sm overflow-x-auto"><table class="w-full text-sm">
<thead class="bg-[#0b2a5b] text-white"><tr>@foreach($columns as $c)<th class="text-left px-4 py-3">{{ $c[1] }}</th>@endforeach<th class="px-4 py-3">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr class="border-b hover:bg-blue-50">
@foreach($columns as $c)@php $v=data_get($item,$c[0]); @endphp<td class="px-4 py-3">{{ ($c[2]??'')==='money'?'$'.number_format($v/100,2):($v instanceof \DateTimeInterface?$v->format('d M Y H:i'):$v) }}</td>@endforeach
<td class="px-4 py-3 whitespace-nowrap"><a class="text-blue-700 font-medium" href="{{ route($routeName.'.show',$item) }}">View</a>
<a class="text-slate-600 font-medium ml-3" href="{{ route($routeName.'.edit',$item) }}">Edit</a>
<form method="post" action="{{ route($routeName.'.destroy',$item) }}" class="inline ml-3" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="text-red-600 font-medium">Delete</button></form></td></tr>
@empty<tr><td colspan="99" class="px-4 py-8 text-center text-slate-500">No records found.</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $items->links() }}</div>@endsection
