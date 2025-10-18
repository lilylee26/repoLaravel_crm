@extends('layouts.app')

@section('title','Dashboard')
@section('page_title','Dashboard')

@section('content')
    {{-- Cards (responsive grid) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-lg border p-4">
            <div class="text-sm text-gray-500">Usuarios Totales</div>
            <div class="mt-2 text-3xl font-semibold">{{ $totalUsers }}</div>
        </div>

        <div class="bg-white rounded-lg border p-4">
            <div class="text-sm text-gray-500">Admins</div>
            <div class="mt-2 text-3xl font-semibold">{{ $admins }}</div>
        </div>

        <div class="bg-white rounded-lg border p-4">
            <div class="text-sm text-gray-500">Gerentes</div>
            <div class="mt-2 text-3xl font-semibold">{{ $gerentes }}</div>
        </div>

        <div class="bg-white rounded-lg border p-4">
            <div class="text-sm text-gray-500">Empleados</div>
            <div class="mt-2 text-3xl font-semibold">{{ $empleados }}</div>
        </div>

    </div>

    {{-- Tabla usuarios recientes --}}
    <div class="bg-white rounded-lg border">
        <div class="flex items-center justify-between px-4 py-3 border-b">
            <h2 class="font-semibold">Usuarios recientes</h2>
            <a href="{{ url('/usuarios') }}" class="text-indigo-600 text-sm hover:underline">Ver todos</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left font-medium px-4 py-2">Nombre</th>
                    <th class="text-left font-medium px-4 py-2">Email</th>
                    <th class="text-left font-medium px-4 py-2">Rol</th>
                    <th class="text-right font-medium px-4 py-2">Acción</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @forelse ($latestUsers as $u)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $u->name }}</td>
                        <td class="px-4 py-2">{{ $u->email }}</td>
                        <td class="px-4 py-2">
                            @php $r = $u->getRoleNames()->first(); @endphp
                            @if($r)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs bg-gray-100 border">
                                    {{ $r }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ url('/usuarios') }}" class="text-indigo-600 hover:underline">Gestionar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Sin usuarios aún</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
