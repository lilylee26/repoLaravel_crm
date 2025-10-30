@extends('layouts.app')

@section('title','Usuarios')
@section('page_title','Usuarios')

@section('content')
<div x-data="usersPage()" x-init="init()">

    {{-- Alertas --}}
    @if(session('ok'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">
            {{ session('ok') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">
            {{ session('error') }}
        </div>
    @endif


{{-- TOOLBAR MODERNA: filtros + exportar + añadir --}}
<div x-data="{ openFilters:false }" class="mb-6">
  <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    {{-- IZQUIERDA: título y botón filtros mobile --}}
    <div class="flex items-center gap-2">
      <h2 class="text-lg font-semibold text-gray-800">Gestión de usuarios</h2>

      {{-- Botón "Filtros" solo en móvil --}}
      <button
        type="button"
        @click="openFilters=!openFilters"
        class="md:hidden inline-flex items-center gap-2 rounded-md border px-3 py-2 text-sm shadow-sm hover:bg-gray-50"
      >
        {{-- icono funnel --}}
        <svg class="h-4 w-4 text-gray-600" viewBox="0 0 20 20" fill="currentColor"><path d="M3 5a1 1 0 011-1h12a1 1 0 01.8 1.6l-4.2 5.6a1 1 0 00-.2.6v2.7a1 1 0 01-1.5.9l-2-1a1 1 0 01-.5-.9v-1.7a1 1 0 00-.2-.6L3.2 5.6A1 1 0 013 5z"/></svg>
        Filtros
      </button>
    </div>

    {{-- DERECHA: Exportar + Añadir --}}
    <div class="flex items-center gap-2 md:justify-end">
      <a href="{{ route('users.export', request()->only(['role','q'])) }}"
         class="inline-flex items-center gap-2 rounded-md border bg-white px-3 py-2 text-sm shadow-sm hover:bg-gray-50">
        {{-- icono download --}}
        <svg class="h-4 w-4 text-gray-700" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3a1 1 0 011 1v8.586l2.293-2.293 1.414 1.414L12 16.414l-4.707-4.707 1.414-1.414L11 12.586V4a1 1 0 011-1z"/><path d="M5 18a1 1 0 011-1h12a1 1 0 110 2H6a1 1 0 01-1-1z"/></svg>
        Exportar CSV
      </a>

      @role('admin')
      <button @click="openCreate()"
              class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-500">
        {{-- icono plus --}}
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2z"/></svg>
        Añadir usuario
      </button>
      @endrole
    </div>
  </div>

  

  {{-- 🔻 FILTROS EN DESKTOP (siempre visibles) --}}
  <form method="GET" action="{{ route('users.index') }}"
        class="mt-3 hidden grid-cols-12 gap-3 rounded-md border bg-white p-3 shadow md:grid">
    <div class="col-span-12 md:col-span-6">
      <label class="mb-1 block text-xs font-medium text-gray-600">Buscar</label>
      <div class="relative">
        <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Nombre o email"
               class="w-full rounded-md border-gray-300 px-3 py-2 pr-9 focus:ring focus:ring-indigo-200" />
        <svg class="pointer-events-none absolute right-3 top-2.5 h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor">
          <path d="M15.5 14h-.79l-.28-.27A6.5 6.5 0 1016 9.5a6.47 6.47 0 00-1.57 4.23l.27.27h.79L20 21.49 21.49 20l-5.99-6zM9.5 14A4.5 4.5 0 119.5 5a4.5 4.5 0 010 9z"/>
        </svg>
      </div>
    </div>

    <div class="col-span-12 md:col-span-3">
      <label class="mb-1 block text-xs font-medium text-gray-600">Rol</label>
      <div class="relative">
        <select name="role"
                class="w-full appearance-none rounded-md border-gray-300 px-3 py-2 pr-8 focus:ring focus:ring-indigo-200">
          <option value="">Todos</option>
          @foreach($roles as $r)
            <option value="{{ $r }}" @selected(($role ?? '') === $r)>{{ ucfirst($r) }}</option>
          @endforeach
        </select>
        <svg class="pointer-events-none absolute right-2 top-3 h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.185l3.71-3.955a.75.75 0 111.08 1.04l-4.25 4.53a.75.75 0 01-1.08 0l-4.25-4.53a.75.75 0 01.02-1.06z"/></svg>
      </div>
    </div>

    <div class="col-span-12 md:col-span-3 flex items-end gap-2">
      <button class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18v2H3zm4 6h10v2H7zm-2 6h14v2H5z"/></svg>
        Filtrar
      </button>
      <a href="{{ route('users.index') }}"
         class="inline-flex items-center gap-2 rounded-md border bg-white px-4 py-2 text-sm hover:bg-gray-50">
        <svg class="h-4 w-4 text-gray-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5 5h14v2H5zm0 6h10v2H5zm0 6h14v2H5z"/></svg>
        Limpiar
      </a>
    </div>
  </form>

  {{-- 🔻 FILTROS EN MÓVIL (acordeón) --}}
  <form method="GET" action="{{ route('users.index') }}"
        x-show="openFilters" x-collapse class="mt-3 grid grid-cols-1 gap-3 rounded-md border bg-white p-3 shadow md:hidden">
    <div>
      <label class="mb-1 block text-xs font-medium text-gray-600">Buscar</label>
      <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Nombre o email"
             class="w-full rounded-md border-gray-300 px-3 py-2 focus:ring focus:ring-indigo-200" />
    </div>

    <div>
      <label class="mb-1 block text-xs font-medium text-gray-600">Rol</label>
      <select name="role" class="w-full rounded-md border-gray-300 px-3 py-2 focus:ring focus:ring-indigo-200">
        <option value="">Todos</option>
        @foreach($roles as $r)
          <option value="{{ $r }}" @selected(($role ?? '') === $r)>{{ ucfirst($r) }}</option>
        @endforeach
      </select>
    </div>

    <div class="flex items-center gap-2">
      <button class="inline-flex flex-1 items-center justify-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
        Filtrar
      </button>
      <a href="{{ route('users.index') }}"
         class="inline-flex items-center justify-center gap-2 rounded-md border bg-white px-4 py-2 text-sm hover:bg-gray-50">
        Limpiar
      </a>
    </div>
  </form>
</div>





    {{-- Tabla --}}
    <div class="overflow-x-auto rounded border bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left font-medium">Nombre</th>
                <th class="px-4 py-3 text-left font-medium">Email</th>
                <th class="px-4 py-3 text-left font-medium">Rol</th>
                <th class="px-4 py-3 text-right font-medium">Acciones</th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @foreach($users as $u)
                @php $role = $u->getRoleNames()->first(); @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $u->name }}</div>
                        <div class="text-xs text-gray-500">@username</div>
                    </td>
                    <td class="px-4 py-3">{{ $u->email }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center rounded-full border bg-gray-100 px-2.5 py-0.5 text-xs">{{ $role ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            @role('admin')
                            <button @click="openEdit({ id: {{ $u->id }}, name: @js($u->name), email: @js($u->email), role: @js($role) })"
                                    class="rounded border px-2 py-1 text-xs hover:bg-gray-100">
                                Editar
                            </button>
                            <form method="POST" action="{{ route('users.destroy',$u) }}" onsubmit="return confirm('¿Eliminar usuario?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="rounded border px-2 py-1 text-xs text-red-600 hover:bg-red-50">Eliminar</button>
                            </form>
                            @endrole
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        
{{-- PAGINACIÓN FUNCIONAL --}}
@if ($users instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $users->hasPages())
  @php
    $current = $users->currentPage();
    $last    = $users->lastPage();
    $start   = max(1, $current - 2);
    $end     = min($last, $current + 2);
  @endphp

  <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
    {{-- Mobile: sólo Previous / Next --}}
    <div class="flex flex-1 justify-between sm:hidden">
      @php $prev = $users->previousPageUrl(); $next = $users->nextPageUrl(); @endphp
      <a href="{{ $prev ?: '#' }}"
         class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium {{ $prev ? 'text-gray-700 hover:bg-gray-50' : 'text-gray-400 cursor-not-allowed' }}"
         aria-disabled="{{ $prev ? 'false' : 'true' }}">
        Anterior
      </a>
      <a href="{{ $next ?: '#' }}"
         class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium {{ $next ? 'text-gray-700 hover:bg-gray-50' : 'text-gray-400 cursor-not-allowed' }}"
         aria-disabled="{{ $next ? 'false' : 'true' }}">
        Siguiente
      </a>
    </div>

    {{-- Desktop: resumen + números --}}
    <div class="hidden w-full items-center justify-between gap-3 sm:flex">
      <div>
        <p class="text-sm text-gray-700">
          Mostrando
          <span class="font-medium">{{ $users->firstItem() }}</span>
          a
          <span class="font-medium">{{ $users->lastItem() }}</span>
          de
          <span class="font-medium">{{ $users->total() }}</span>
          resultados
        </p>
      </div>

      <nav aria-label="Paginación" class="isolate inline-flex -space-x-px rounded-md shadow">
        {{-- Botón Anterior --}}
        <a href="{{ $users->previousPageUrl() ?: '#' }}"
           class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 {{ $users->onFirstPage() ? 'pointer-events-none opacity-50' : '' }}"
           aria-disabled="{{ $users->onFirstPage() ? 'true' : 'false' }}">
          <span class="sr-only">Anterior</span>
          <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" />
          </svg>
        </a>

        {{-- Primeras páginas / elipsis --}}
        @if ($start > 1)
          <a href="{{ $users->url(1) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">1</a>
          @if ($start > 2)
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-inset ring-gray-300">…</span>
          @endif
        @endif

        {{-- Ventana de páginas centrada en la actual --}}
        @for ($page = $start; $page <= $end; $page++)
          @if ($page == $current)
            <span class="relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">{{ $page }}</span>
          @else
            <a href="{{ $users->url($page) }}"
               class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
              {{ $page }}
            </a>
          @endif
        @endfor

        {{-- Últimas páginas / elipsis --}}
        @if ($end < $last)
          @if ($end < $last - 1)
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-inset ring-gray-300">…</span>
          @endif
          <a href="{{ $users->url($last) }}"
             class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
            {{ $last }}
          </a>
        @endif

        {{-- Botón Siguiente --}}
        <a href="{{ $users->nextPageUrl() ?: '#' }}"
           class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 {{ $users->hasMorePages() ? '' : 'pointer-events-none opacity-50' }}"
           aria-disabled="{{ $users->hasMorePages() ? 'false' : 'true' }}">
          <span class="sr-only">Siguiente</span>
          <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" />
          </svg>
        </a>
      </nav>
    </div>
  </div>
@endif





    </div>

    {{-- Modal crear/editar --}}
    <template x-if="showModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="close()">
            <div class="w-full max-w-lg rounded bg-white shadow-xl">
                <div class="flex items-center justify-between border-b px-4 py-3">
                    <h3 class="font-semibold" x-text="isEdit ? 'Editar usuario' : 'Añadir usuario'"></h3>
                    <button class="rounded p-1 hover:bg-gray-100" @click="close()">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M18.3 5.71L12 12l6.3 6.29-1.41 1.42L10.59 13.4 4.29 19.7 2.88 18.29 9.17 12 2.88 5.71 4.29 4.29 10.59 10.6l6.3-6.3z"/></svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" class="px-4 py-4 space-y-4">
                    @csrf
                    <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                    <div>
                        <label class="block text-sm text-gray-600">Nombre</label>
                        <input class="mt-1 w-full rounded border px-3 py-2 focus:outline-none focus:ring"
                               name="name" x-model="form.name" required>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600">Email</label>
                        <input class="mt-1 w-full rounded border px-3 py-2 focus:outline-none focus:ring"
                               type="email" name="email" x-model="form.email" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600">Contraseña <span class="text-gray-400 text-xs" x-show="isEdit">(deja vacío para no cambiar)</span></label>
                            <input class="mt-1 w-full rounded border px-3 py-2 focus:outline-none focus:ring"
                                   type="password" name="password" x-model="form.password" :required="!isEdit">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600">Rol</label>
                            <select class="mt-1 w-full rounded border px-3 py-2 focus:outline-none focus:ring"
                                    name="role" x-model="form.role" required>
                                @foreach($roles as $r)
                                    <option value="{{ $r }}">{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" class="rounded border px-4 py-2 hover:bg-gray-50" @click="close()">Cancelar</button>
                        <button class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500" x-text="isEdit ? 'Guardar' : 'Crear'"></button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>

{{-- Componente Alpine --}}
<script>
function usersPage() {
    return {
        showModal: false,
        isEdit: false,
        form: { id:null, name:'', email:'', password:'', role:'empleado' },
        formAction: '{{ route('users.store') }}',

        init() {},

        openCreate() {
            this.isEdit = false;
            this.form = { id:null, name:'', email:'', password:'', role:'empleado' };
            this.formAction = '{{ route('users.store') }}';
            this.showModal = true;
        },

        openEdit(u) {
            this.isEdit = true;
            this.form = { id: u.id, name: u.name, email: u.email, password:'', role: u.role ?? 'empleado' };
            this.formAction = '{{ url('/usuarios') }}/' + u.id;
            this.showModal = true;
        },

        close() {
            this.showModal = false;
        }
    }
}
</script>
@endsection
