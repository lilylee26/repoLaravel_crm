<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}"
      x-data="{ openSidebar:false, openUsers:false }"
      class="h-full bg-gray-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','CRM')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="h-full text-gray-800">
    <!-- Contenedor principal -->
    <div class="min-h-screen flex">

        {{-- Sidebar fijo (propio scroll) --}}
        <aside
            class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r
                   transform transition-transform duration-200
                   overflow-y-auto"
            :class="openSidebar ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

            <div class="h-16 flex items-center px-6 border-b">
                <span class="inline-flex items-center gap-2 font-semibold">
                    <svg class="w-6 h-6 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="12" r="10"/>
                    </svg>
                    CRM
                </span>
            </div>

            <nav class="p-4 space-y-1">
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-medium' : '' }}">
                    <svg class="w-5 h-5 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 13h7V4H4v9zm0 7h7v-5H4v5zm9 0h7V11h-7v9zm0-18v5h7V2h-7z"/>
                    </svg>
                    Dashboard
                </a>

                {{-- Usuarios con submenú --}}
                <div class="space-y-1">
                    <button
                        @click="openUsers = !openUsers"
                        class="flex w-full items-center justify-between gap-2 px-3 py-2 rounded hover:bg-gray-100 transition"
                        aria-controls="users-submenu" :aria-expanded="openUsers">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
                            </svg>
                            <span>Usuarios</span>
                        </div>
                        <svg :class="openUsers ? 'rotate-90 text-indigo-600' : 'text-gray-400'"
                             class="w-4 h-4 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 6L14 10L6 14V6Z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div id="users-submenu" x-show="openUsers" x-collapse class="pl-6 space-y-1">
                        <a href="{{ url('/usuarios') }}"
                           class="block px-3 py-2 text-sm rounded hover:bg-gray-100">
                            Lista de usuarios
                        </a>

                        @role('admin')
                        <a href="{{ route('roles.index') }}"
                           class="block px-3 py-2 text-sm rounded hover:bg-gray-100">
                            Roles
                        </a>
                        <a href="{{ route('permissions.index') }}"
                           class="block px-3 py-2 text-sm rounded hover:bg-gray-100">
                            Permisos
                        </a>
                        @endrole
                    </div>
                </div>
            </nav>

            {{-- Pie del sidebar --}}
            <div class="mt-auto p-4 border-t">
                <div class="text-sm text-gray-500">Bienvenido,</div>
                <div class="font-medium truncate">{{ auth()->user()->name }}</div>
            </div>
        </aside>

        {{-- Overlay móvil --}}
        <div class="fixed inset-0 z-20 bg-black/30 md:hidden"
             x-show="openSidebar" x-transition.opacity
             @click="openSidebar=false"></div>

        {{-- Panel derecho (desplazado a la derecha en md+) --}}
        <div class="flex-1 flex flex-col min-w-0 md:ml-64">

            {{-- Topbar sticky --}}
            <header class="sticky top-0 z-20 h-16 bg-white border-b flex items-center justify-between px-4 md:px-6">
                <div class="flex items-center gap-2">
                    <button class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded hover:bg-gray-100"
                            @click="openSidebar = true" aria-label="Abrir menú">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/>
                        </svg>
                    </button>
                    <h1 class="text-lg md:text-xl font-semibold">@yield('page_title','Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:block text-sm text-gray-600">Hola, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="px-3 py-1.5 text-sm bg-gray-800 text-white rounded hover:bg-gray-700">
                            Salir
                        </button>
                    </form>
                </div>
            </header>

            {{-- Contenido (solo esto hace scroll) --}}
            <main class="p-4 md:p-6 overflow-x-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
