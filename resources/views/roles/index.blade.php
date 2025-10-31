@extends('layouts.app')

@section('title','Roles')
@section('page_title','Roles')

@section('content')
    @if(session('ok'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('ok') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
    @endif

    {{-- Toolbar --}}
    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="max-w-xs">
            <div class="relative">
                <input type="text" name="q" value="{{ $q }}" placeholder="Buscar rol…" class="w-full rounded border px-3 py-2 pr-8">
                <svg class="pointer-events-none absolute right-2 top-2.5 h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1016 9.5a6.5 6.5 0 00-1.6 4.2l.3.3h.8L20 21.5 21.5 20l-6-6z"/></svg>
            </div>
        </form>

        <form method="POST" action="{{ route('roles.store') }}" class="flex items-center gap-2">
            @csrf
            <input name="name" required placeholder="Nuevo rol (p. ej. soporte)" class="rounded border px-3 py-2">
            <button class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">Crear rol</button>
        </form>
    </div>

    {{-- Tabla --}}
    <div class="overflow-x-auto rounded border bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">Rol</th>
                <th class="px-4 py-3 text-left">Permisos</th>
                <th class="px-4 py-3 text-left">Usuarios</th>
                <th class="px-4 py-3 text-right">Acciones</th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @foreach($roles as $role)
                <tr class="align-top">
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('roles.update',$role) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <input name="name" value="{{ $role->name }}" class="rounded border px-2 py-1">
                            <button class="rounded border px-2 py-1 hover:bg-gray-50">Guardar</button>
                        </form>
                    </td>

                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('roles.sync',$role) }}" class="space-y-2">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 max-w-3xl">
                                @foreach($permissions as $p)
                                    <label class="inline-flex items-center gap-2 text-xs">
                                        <input type="checkbox" name="permissions[]"
                                               value="{{ $p->name }}"
                                               @checked($role->hasPermissionTo($p->name))>
                                        <span class="rounded border bg-gray-50 px-2 py-0.5">{{ $p->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div>
                                <button class="mt-2 rounded bg-slate-700 px-3 py-1 text-xs text-white hover:bg-slate-600">
                                    Actualizar permisos
                                </button>
                            </div>
                        </form>
                    </td>

                    <td class="px-4 py-3">{{ $role->users_count }}</td>

                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('roles.destroy',$role) }}"
                              onsubmit="return confirm('¿Eliminar este rol?')"
                              class="inline">
                            @csrf @method('DELETE')
                            <button class="rounded border px-2 py-1 text-xs text-red-600 hover:bg-red-50"
                                    @disabled($role->name==='admin')>
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $roles->links() }}
        </div>
    </div>
@endsection
