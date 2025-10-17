@extends('layouts.app')

@section('title','Editar usuario')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Editar usuario</h1>

  @if ($errors->any())
    <div class="mb-4 text-sm text-red-600">
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('users.update',$user) }}" method="POST" class="bg-white border rounded p-4 max-w-xl">
    @csrf @method('PUT')

    <label class="block text-sm">Nombre</label>
    <input name="name" value="{{ old('name',$user->name) }}" class="mt-1 mb-3 w-full border rounded px-3 py-2">

    <label class="block text-sm">Email</label>
    <input name="email" type="email" value="{{ old('email',$user->email) }}" class="mt-1 mb-3 w-full border rounded px-3 py-2">

    <label class="block text-sm">Password (opcional)</label>
    <input name="password" type="password" class="mt-1 mb-3 w-full border rounded px-3 py-2">
    <label class="block text-sm">Confirmar Password</label>
    <input name="password_confirmation" type="password" class="mt-1 mb-4 w-full border rounded px-3 py-2">

    <label class="block text-sm">Roles</label>
    <div class="mt-1 mb-4 flex flex-wrap gap-3">
      @foreach ($roles as $id => $name)
        <label class="inline-flex items-center gap-2 text-sm">
          <input type="checkbox" name="roles[]" value="{{ $id }}"
                 @checked(in_array($id,$userRoles))> {{ $name }}
        </label>
      @endforeach
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('users.index') }}" class="px-3 py-2 rounded border">Cancelar</a>
      <button class="px-3 py-2 rounded bg-black text-white">Guardar</button>
    </div>
  </form>
@endsection
