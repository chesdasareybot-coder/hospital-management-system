<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login — MediCare HMS</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-gradient-to-br from-[#0b2a5b] to-[#123f82] grid place-items-center p-4">
<div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8">
 <div class="w-14 h-14 rounded-2xl bg-red-600 text-white grid place-items-center text-3xl font-bold mb-4">+</div>
 <h1 class="text-2xl font-bold text-[#0b2a5b]">MediCare HMS</h1><p class="text-slate-500 mb-6">Sign in to manage your hospital.</p>
 @if($errors->any())<div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded-xl">{{ $errors->first() }}</div>@endif
 <form method="post" action="{{ route('login') }}" class="space-y-4">@csrf
  <label class="block text-sm font-medium">Email<input name="email" type="email" required value="{{ old('email','admin@hospital.test') }}" class="mt-1 w-full border rounded-xl px-3 py-2"></label>
  <label class="block text-sm font-medium">Password<input name="password" type="password" required class="mt-1 w-full border rounded-xl px-3 py-2"></label>
  <button class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-xl">Login</button></form>
 <p class="text-xs text-slate-500 mt-5">Demo: admin@hospital.test / password</p></div></body></html>
