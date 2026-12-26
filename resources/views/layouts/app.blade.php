<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'MediCare HMS' }} — MediCare HMS</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','ui-sans-serif','system-ui']},colors:{navy:{50:'#eef4ff',100:'#dbe7fe',600:'#1d4ed8',700:'#123f82',800:'#0b2a5b',900:'#071d40'},teal2:'#0d9488'},boxShadow:{card:'0 1px 3px rgba(15,23,42,.06),0 8px 24px -12px rgba(15,23,42,.12)'}}}}</script>
<style>
 body{font-family:Inter,system-ui,sans-serif;-webkit-font-smoothing:antialiased}
 .navlink{display:flex;align-items:center;gap:.65rem;padding:.55rem .75rem;border-radius:.65rem;font-size:.875rem;font-weight:500;color:#bfdbfe;transition:.15s}
 .navlink:hover{background:rgba(255,255,255,.08);color:#fff}
 .navlink.active{background:linear-gradient(90deg,#0d9488,#0891b2);color:#fff;box-shadow:0 6px 16px -6px rgba(13,148,136,.7)}
 .navlink svg{width:18px;height:18px;flex:none}
 .btn{display:inline-flex;align-items:center;gap:.45rem;font-weight:600;font-size:.875rem;padding:.6rem 1.1rem;border-radius:.7rem;transition:.15s}
 .btn-primary{background:linear-gradient(90deg,#0d9488,#0891b2);color:#fff;box-shadow:0 6px 16px -6px rgba(13,148,136,.6)} .btn-primary:hover{filter:brightness(1.08)}
 .btn-navy{background:#0b2a5b;color:#fff}.btn-navy:hover{background:#123f82}
 .btn-ghost{background:#fff;color:#334155;border:1px solid #e2e8f0}.btn-ghost:hover{background:#f8fafc}
 .input{width:100%;border:1px solid #e2e8f0;border-radius:.7rem;padding:.6rem .85rem;font-size:.9rem;background:#fff;transition:.15s}
 .input:focus{outline:none;border-color:#0d9488;box-shadow:0 0 0 3px rgba(13,148,136,.15)}
 .card{background:#fff;border:1px solid #e8eef5;border-radius:1rem;box-shadow:0 1px 3px rgba(15,23,42,.05),0 10px 28px -16px rgba(15,23,42,.14)}
 .badge{display:inline-flex;align-items:center;gap:.3rem;padding:.18rem .6rem;border-radius:999px;font-size:.72rem;font-weight:600;text-transform:capitalize}
 .badge::before{content:'';width:6px;height:6px;border-radius:99px;background:currentColor}
 nav[role=navigation]{display:flex;align-items:center;justify-content:space-between;gap:1rem;font-size:.85rem;color:#64748b}
 nav[role=navigation] a,nav[role=navigation] span{padding:.4rem .7rem;border-radius:.55rem}
 nav[role=navigation] a{background:#fff;border:1px solid #e2e8f0;color:#334155} nav[role=navigation] a:hover{border-color:#0d9488;color:#0d9488}
 ::-webkit-scrollbar{width:8px;height:8px}::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:99px}
</style></head>
@php
$icons=[
'dashboard'=>'M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
'patients.index'=>'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 015-3.87M12 12a4 4 0 100-8 4 4 0 000 8zm6-4a3 3 0 11-3-3',
'doctors.index'=>'M12 4v16m8-8H4M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z',
'departments.index'=>'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 10h.01M15 10h.01M12 13h.01',
'appointments.index'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
'medical-records.index'=>'M9 12h6m-6 4h6M9 3h6l5 5v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h5z',
'prescriptions.index'=>'M19.5 12.6L12.6 19.5a4.95 4.95 0 01-7-7l6.9-6.9a4.95 4.95 0 117 7zM8.5 8.5l7 7',
'pharmacy.index'=>'M20 7l-8-4-8 4v10l8 4 8-4V7zM4 7l8 4 8-4M12 11v10',
'billing.index'=>'M3 10h18M7 15h4m-4 4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
'laboratory.index'=>'M9 3h6M10 3v6L4.5 19a2 2 0 001.8 3h11.4a2 2 0 001.8-3L14 9V3M7 15h10',
'inventory.index'=>'M20 7l-8-4-8 4v10l8 4 8-4V7zM4 7l8 4 8-4M12 11v10M8 5.5l8 4',
'reports'=>'M4 20V10m6 10V4m6 16v-7m4 7H2'];
$groups=['Main'=>[['dashboard','Dashboard']],'Clinical'=>[['patients.index','Patients'],['doctors.index','Doctors'],['departments.index','Departments'],['appointments.index','Appointments'],['medical-records.index','Medical Records'],['prescriptions.index','Prescriptions']],'Operations'=>[['pharmacy.index','Pharmacy'],['billing.index','Billing'],['laboratory.index','Laboratory'],['inventory.index','Inventory'],['reports','Reports']]];
$user=auth()->user(); $initials=collect(explode(' ',$user->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->implode('');
@endphp
<body class="bg-[#f4f7fb] text-slate-800">
<div class="flex min-h-screen">
 <div id="overlay" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden" onclick="toggleSidebar(false)"></div>
 <aside id="sidebar" class="fixed lg:sticky top-0 z-40 h-screen w-[260px] shrink-0 -translate-x-full lg:translate-x-0 transition-transform duration-200 bg-gradient-to-b from-navy-900 via-navy-800 to-[#0a3b4d] text-white flex flex-col">
  <div class="flex items-center gap-3 px-5 pt-6 pb-5 border-b border-white/10">
   <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 grid place-items-center shadow-lg shadow-teal-900/40">
    <svg class="w-6 h-6" fill="none" stroke="white" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l2.5-6 4 12L16 12h5"/></svg></div>
   <div><div class="font-extrabold tracking-tight leading-tight">MediCare HMS</div><div class="text-[11px] uppercase tracking-widest text-teal-300/90 font-semibold">Hospital Admin</div></div>
  </div>
  <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
   @foreach($groups as $g=>$links)<div>
    <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-[.14em] text-blue-300/70">{{ $g }}</div>
    <div class="space-y-0.5">@foreach($links as [$route,$label])
     <a href="{{ route($route) }}" class="navlink {{ request()->routeIs(str_replace('.index','.*',$route))||request()->routeIs($route)?'active':'' }}">
      <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$route] }}"/></svg>{{ $label }}</a>
    @endforeach</div></div>@endforeach
  </nav>
  <div class="p-4 border-t border-white/10">
   <div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-400 to-teal-600 grid place-items-center font-bold text-sm ring-2 ring-white/25">{{ $initials }}</div>
    <div class="min-w-0 flex-1"><div class="font-semibold text-sm truncate">{{ $user->name }}</div><div class="text-xs text-teal-300 capitalize">{{ $user->role }}</div></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button title="Logout" class="p-2 rounded-lg hover:bg-white/10 text-blue-200 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button></form>
   </div></div>
 </aside>
 <div class="flex-1 min-w-0 flex flex-col">
  <header class="sticky top-0 z-20 bg-white/85 backdrop-blur border-b border-slate-200/80">
   <div class="flex items-center gap-3 px-4 sm:px-6 lg:px-8 h-16">
    <button class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-slate-100" onclick="toggleSidebar(true)"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    <form action="{{ route('patients.index') }}" class="hidden sm:flex flex-1 max-w-md relative">
     <svg class="w-4.5 h-4.5 w-[18px] h-[18px] absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/></svg>
     <input name="q" placeholder="Search patients…" class="w-full bg-slate-100/80 border border-transparent rounded-full pl-10 pr-4 py-2 text-sm focus:bg-white focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 outline-none transition">
    </form>
    <div class="flex-1 sm:hidden"></div>
    <div class="hidden md:flex items-center gap-2 text-sm text-slate-500"><svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>{{ now()->format('l, d M Y') }}</div>
    <span class="hidden sm:inline-flex badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">System online</span>
    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-navy-700 to-teal-600 text-white grid place-items-center font-bold text-xs">{{ $initials }}</div>
   </div>
  </header>
  <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 lg:py-8 max-w-[1400px] w-full mx-auto">
   @if(session('success'))<div class="mb-5 flex gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium"><svg class="w-5 h-5 flex-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ session('success') }}</div>@endif
   @if($errors->any())<div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
   @yield('content')
   <footer class="mt-10 text-xs text-slate-400 flex justify-between"><span>MediCare HMS · Hospital Management System</span><span>{{ now()->format('Y') }}</span></footer>
  </main>
 </div>
</div>
<script>function toggleSidebar(open){document.getElementById('sidebar').classList.toggle('-translate-x-full',!open);document.getElementById('overlay').classList.toggle('hidden',!open)}</script>
@stack('scripts')</body></html>
