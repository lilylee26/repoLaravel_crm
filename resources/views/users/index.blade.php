@extends('layouts.app')

@section('title','Usuarios')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">Usuarios</h1>
    @role('admin')
      <a href="{{ route('users.create') }}" class="bg-black text-white px-3 py-2 rounded text-sm">+ Nuevo</a>
    @endrole
  </div>

  <form action="{{ route('users.index') }}" method="GET" class="mb-4">
    <input type="text" name="q" value="{{ $q }}" placeholder="Buscar por nombre o email"
           class="border rounded px-3 py-2 w-full max-w-md">
  </form>

  @if (session('ok'))
    <div class="mb-4 text-green-700 text-sm">{{ session('ok') }}</div>
  @endif
  @if (session('error'))
    <div class="mb-4 text-red-700 text-sm">{{ session('error') }}</div>
  @endif

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-left">
        <tr>
          <th class="px-4 py-2">Nombre</th>
          <th class="px-4 py-2">Email</th>
          <th class="px-4 py-2">Roles</th>
          <th class="px-4 py-2"></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($users as $u)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $u->name }}</td>
            <td class="px-4 py-2">{{ $u->email }}</td>
            <td class="px-4 py-2">
              @foreach ($u->roles as $r)
                <span class="inline-block text-xs px-2 py-1 bg-gray-100 rounded mr-1">{{ $r->name }}</span>
              @endforeach
            </td>
            <td class="px-4 py-2 text-right">
              @role('admin')
                <a href="{{ route('users.edit',$u) }}" class="text-blue-600 mr-3">Editar</a>
                <form action="{{ route('users.destroy',$u) }}" method="POST" class="inline"
                      onsubmit="return confirm('¿Eliminar usuario?')">
                  @csrf @method('DELETE')
                  <button class="text-red-600">Eliminar</button>
                </form>
              @endrole
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Sin resultados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $users->links() }}
  </div>
@endsection
