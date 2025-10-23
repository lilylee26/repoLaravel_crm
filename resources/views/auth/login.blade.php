@extends('layouts.guest')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50 p-2">
  <div class="w-full max-w-md">
    <div class="flex justify-center mb-2">
      <svg class="w-12 h-12 text-indigo-600" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l9 4.9v9.8L12 22 3 16.7V6.9L12 2z"/></svg>
    </div>

    <div class="bg-white/80 backdrop-blur shadow-xl rounded-2xl p-6 sm:p-8 border border-indigo-50">
      <h1 class="text-xl font-semibold text-gray-800 mb-1">Bienvenido al CRM</h1>
      <p class="text-sm text-gray-500 mb-6">Ingresa a tu cuenta para continuar</p>

      @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="space-y-3">
        @csrf

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7m0 0H5m7 0h7"/></svg>
            </span>
            <input type="email" name="email" value="{{ old('email', 'admin@admin.com') }}"
                   required autofocus autocomplete="username"
                   class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-gray-200 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 outline-none transition text-gray-800 placeholder:text-gray-400"
                   placeholder="tu@correo.com">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c.5304 0 1.0391-.2107 1.4142-.5858C13.7893 10.0391 14 9.5304 14 9s-.2107-1.0391-.5858-1.4142C13.0391 7.2107 12.5304 7 12 7s-1.0391.2107-1.4142.5858C10.2107 7.9609 10 8.4696 10 9s.2107 1.0391.5858 1.4142C10.9609 10.7893 11.4696 11 12 11z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21a7 7 0 10-14 0h14z"/></svg>
            </span>
            <input id="password" type="password" name="password" value="admin"
                   required autocomplete="current-password"
                   class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-gray-200 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 outline-none transition text-gray-800 placeholder:text-gray-400"
                   placeholder="••••••••">
            <button type="button" onclick="const i=document.getElementById('password'); i.type = i.type==='password'?'text':'password'"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <label class="inline-flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400">
            Recuérdame
          </label>
          @if (Route::has('password.request'))
            <a class="text-sm text-indigo-600 hover:text-indigo-700" href="{{ route('password.request') }}">
              ¿Olvidaste tu contraseña?
            </a>
          @endif
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-indigo-600 text-white font-medium shadow-lg shadow-indigo-200 hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 transition">
          Iniciar sesión
        </button>
      </form>

    </div>
  </div>
</div>
@endsection





