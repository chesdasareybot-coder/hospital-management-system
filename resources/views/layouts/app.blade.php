<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'Hospital Management System' }}</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-100 text-slate-800"><div class="flex min-h-screen">
<aside class="w-64 shrink-0 bg-[#0b2a5b] text-white p-5 hidden md:block">
 <div class="flex items-center gap-3 mb-8"><div class="w-11 h-11 rounded-xl bg-red-600 grid place-items-center text-2xl font-bold">+</div>
 <div><div class="font-bold leading-tight">MediCare HMS</div><div class="text-xs text-blue-200">Hospital Management</div></div></div>
 <nav class="space-y-1 text-sm">
 @foreach([['dashboard','Dashboard'],['patients.index','Patients'],['doctors.index','Doctors'],['departments.index','Departments'],['appointments.index','Appointments'],['medical-records.index','Medical Records'],['prescriptions.index','Prescriptions'],['pharmacy.index','Pharmacy'],['billing.index','Billing'],['laboratory.index','Laboratory'],['inventory.index','Inventory'],['reports','Reports']] as [$route,$label])
  <a href="{{ route($route) }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs(str_replace('.index','.*',$route))||request()->routeIs($route)?'bg-red-600':'' }}">{{ $label }}</a>
 @endforeach</nav>
 <div class="mt-10 text-xs text-blue-200">{{ auth()->user()->name }}<br><span class="capitalize">{{ auth()->user()->role }}</span></div>
 <form method="post" action="{{ route('logout') }}" class="mt-3">@csrf<button class="text-sm bg-white/10 px-3 py-2 rounded-lg w-full text-left">Logout</button></form>
</aside>
<main class="flex-1 p-4 md:p-8 min-w-0">
 <div class="md:hidden mb-4 flex gap-2 overflow-x-auto text-sm">@foreach([['dashboard','Dashboard'],['patients.index','Patients'],['appointments.index','Appointments'],['billing.index','Billing'],['reports','Reports']] as [$route,$label])<a class="bg-[#0b2a5b] text-white px-3 py-2 rounded-lg whitespace-nowrap" href="{{ route($route) }}">{{ $label }}</a>@endforeach</div>
 @if(session('success'))<div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl">{{ session('success') }}</div>@endif
 @if($errors->any())<div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
 @yield('content')</main></div></body></html>
