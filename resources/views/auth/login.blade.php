<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in — MediCare HMS</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script><style>body{font-family:Inter,system-ui,sans-serif}.input{width:100%;border:1px solid #e2e8f0;border-radius:.75rem;padding:.75rem 1rem .75rem 2.75rem;font-size:.95rem;transition:.15s}.input:focus{outline:none;border-color:#0d9488;box-shadow:0 0 0 4px rgba(13,148,136,.14)}</style></head>
<body class="min-h-screen grid lg:grid-cols-2 bg-white">
 <div class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-[#071d40] via-[#0b2a5b] to-[#0a4a52] text-white p-12">
  <div class="absolute -right-32 -top-32 w-96 h-96 rounded-full bg-teal-500/20 blur-3xl"></div>
  <div class="absolute -left-24 bottom-0 w-80 h-80 rounded-full bg-cyan-500/20 blur-3xl"></div>
  <div class="relative flex items-center gap-3">
   <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-600 grid place-items-center shadow-xl"><svg class="w-7 h-7" fill="none" stroke="white" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l2.5-6 4 12L16 12h5"/></svg></div>
   <div><div class="font-extrabold text-lg leading-tight">MediCare HMS</div><div class="text-[11px] uppercase tracking-widest text-teal-300 font-semibold">Hospital Admin</div></div>
  </div>
  <div class="relative max-w-md">
   <h1 class="text-4xl font-extrabold tracking-tight leading-tight">Care, organized.<br><span class="text-teal-300">Every patient, every day.</span></h1>
   <p class="mt-4 text-blue-100/90 leading-relaxed">Patients, appointments, pharmacy, laboratory and billing — one professional workspace for your whole hospital team.</p>
   <div class="grid grid-cols-3 gap-3 mt-8">
    @foreach([['13','Modules'],['8','Staff roles'],['24/7','Access']] as [$n,$l])
    <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/10 p-4"><div class="text-2xl font-extrabold">{{ $n }}</div><div class="text-xs text-blue-200 mt-0.5">{{ $l }}</div></div>@endforeach
   </div>
  </div>
  <p class="relative text-xs text-blue-200/70">Secure role-based access · Audit logged · Demo environment</p>
 </div>
 <div class="flex items-center justify-center p-6 sm:p-10">
  <div class="w-full max-w-[400px]">
   <div class="lg:hidden flex items-center gap-3 mb-8"><div class="w-11 h-11 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 grid place-items-center"><svg class="w-6 h-6" fill="none" stroke="white" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l2.5-6 4 12L16 12h5"/></svg></div><div class="font-extrabold text-lg text-slate-900">MediCare HMS</div></div>
   <h2 class="text-[28px] font-extrabold tracking-tight text-slate-900">Welcome back</h2>
   <p class="text-slate-500 text-sm mt-1.5 mb-8">Sign in to your hospital workspace to continue.</p>
   @if($errors->any())<div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">{{ $errors->first() }}</div>@endif
   <form method="post" action="{{ route('login') }}" class="space-y-5">@csrf
    <div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Email address</label>
     <div class="relative"><svg class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.9 5.3a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
     <input name="email" type="email" required value="{{ old('email','admin@hospital.test') }}" class="input" placeholder="you@hospital.com"></div></div>
    <div><label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
     <div class="relative"><svg class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path stroke-linecap="round" d="M8 11V7a4 4 0 118 0v4"/></svg>
     <input name="password" type="password" required class="input" placeholder="••••••••"></div></div>
    <button class="w-full bg-gradient-to-r from-teal-600 to-cyan-600 hover:brightness-110 active:scale-[.99] transition text-white font-bold py-3.5 rounded-xl shadow-lg shadow-teal-600/25">Sign in →</button>
   </form>
   <div class="mt-7 rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-center text-xs text-slate-500">Demo account&nbsp; <b class="text-slate-700">admin@hospital.test</b> · password <b class="text-slate-700">password</b></div>
  </div>
 </div>
</body></html>
