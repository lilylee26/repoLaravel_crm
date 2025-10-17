<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'

type User = {
  id: number
  name: string
  email: string
  roles: string[]
  created_at: string
}

const props = defineProps<{
  users: { data: User[], links: any[], meta?: any } // paginator transformado por Resource
  roles: string[]
  filters: { search?: string }
  can: { create: boolean; edit: boolean; delete: boolean }
  flash?: { success?: string; error?: string }
}>()

// búsqueda
const search = ref(props.filters?.search ?? '')
watch(search, (val) => {
  router.get(
    route('users.index'),
    { search: val },
    { preserveState: true, replace: true }
  )
})

// modal
const open = ref(false)
const isEdit = ref(false)
const currentId = ref<number|null>(null)

// form de crear/editar
const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  roles: [] as string[],
})

// abrir modal para crear
function openCreate() {
  isEdit.value = false
  currentId.value = null
  form.reset()
  form.clearErrors()
  open.value = true
}

// abrir modal para editar
function openEdit(u: User) {
  isEdit.value = true
  currentId.value = u.id
  form.reset()
  form.clearErrors()
  form.name = u.name
  form.email = u.email
  form.password = ''
  form.password_confirmation = ''
  form.roles = [...u.roles]
  open.value = true
}

// guardar (create/update)
function save() {
  if (isEdit.value && currentId.value) {
    form.put(route('users.update', currentId.value), {
      onSuccess: () => { open.value = false },
    })
  } else {
    form.post(route('users.store'), {
      onSuccess: () => { open.value = false },
    })
  }
}

// eliminar
function destroyUser(id: number) {
  if (!confirm('¿Eliminar este usuario?')) return
  router.delete(route('users.destroy', id))
}

const hasFlash = computed(() => !!props.flash?.success || !!props.flash?.error)
</script>

<template>
  <Head title="Usuarios" />

  <div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Usuarios</h1>

    <!-- Flash -->
    <div v-if="hasFlash" class="mb-4">
      <div
        v-if="flash?.success"
        class="rounded bg-green-100 text-green-800 px-3 py-2"
      >
        {{ flash?.success }}
      </div>
      <div
        v-if="flash?.error"
        class="rounded bg-red-100 text-red-800 px-3 py-2"
      >
        {{ flash?.error }}
      </div>
    </div>

    <!-- Barra -->
    <div class="flex items-center justify-between mb-3 gap-3">
      <input
        v-model="search"
        type="text"
        placeholder="Buscar por nombre o email…"
        class="w-full md:w-64 rounded border px-3 py-2"
      />
      <button
        v-if="can.create"
        @click="openCreate"
        class="rounded bg-black text-white px-3 py-2"
      >
        + Añadir usuario
      </button>
    </div>

    <!-- Tabla -->
    <div class="overflow-x-auto rounded border">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
          <tr>
            <th class="text-left p-3">Nombre</th>
            <th class="text-left p-3">Email</th>
            <th class="text-left p-3">Roles</th>
            <th class="text-left p-3">Creado</th>
            <th class="p-3"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in users.data" :key="u.id" class="border-t">
            <td class="p-3">{{ u.name }}</td>
            <td class="p-3">{{ u.email }}</td>
            <td class="p-3">
              <span
                v-for="r in u.roles"
                :key="r"
                class="inline-block text-xs bg-indigo-100 text-indigo-700 rounded px-2 py-0.5 mr-1"
              >
                {{ r }}
              </span>
            </td>
            <td class="p-3">{{ u.created_at }}</td>
            <td class="p-3 text-right space-x-2">
              <button
                v-if="can.edit"
                class="rounded border px-2 py-1"
                @click="openEdit(u)"
              >
                Editar
              </button>
              <button
                v-if="can.delete"
                class="rounded border px-2 py-1 text-red-700 border-red-300"
                @click="destroyUser(u.id)"
              >
                Eliminar
              </button>
            </td>
          </tr>
          <tr v-if="users.data.length === 0">
            <td colspan="5" class="p-6 text-center text-gray-500">
              No hay usuarios…
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Paginación simple -->
    <div class="flex justify-center gap-2 mt-4">
      <a
        v-for="(l, i) in users.links"
        :key="i"
        v-html="l.label"
        :class="[
          'px-3 py-1 rounded border',
          l.active ? 'bg-black text-white' : 'bg-white'
        ]"
        :href="l.url || '#'"
        @click.prevent="l.url && router.visit(l.url, { preserveState: true })"
      />
    </div>

    <!-- Modal -->
    <div
      v-if="open"
      class="fixed inset-0 bg-black/40 grid place-items-center p-4"
    >
      <div class="bg-white w-full max-w-xl rounded p-6">
        <h2 class="text-lg font-semibold mb-4">
          {{ isEdit ? 'Editar usuario' : 'Nuevo usuario' }}
        </h2>

        <form @submit.prevent="save" class="space-y-4">
          <div>
            <label class="block text-sm mb-1">Nombre</label>
            <input v-model="form.name" class="w-full rounded border px-3 py-2" />
            <p v-if="form.errors.name" class="text-xs text-red-600">
              {{ form.errors.name }}
            </p>
          </div>

          <div>
            <label class="block text-sm mb-1">Email</label>
            <input v-model="form.email" class="w-full rounded border px-3 py-2" />
            <p v-if="form.errors.email" class="text-xs text-red-600">
              {{ form.errors.email }}
            </p>
          </div>

          <div class="grid md:grid-cols-2 gap-3">
            <div>
              <label class="block text-sm mb-1">
                {{ isEdit ? 'Nuevo password (opcional)' : 'Password' }}
              </label>
              <input
                v-model="form.password"
                type="password"
                class="w-full rounded border px-3 py-2"
              />
              <p v-if="form.errors.password" class="text-xs text-red-600">
                {{ form.errors.password }}
              </p>
            </div>

            <div>
              <label class="block text-sm mb-1">Confirmación</label>
              <input
                v-model="form.password_confirmation"
                type="password"
                class="w-full rounded border px-3 py-2"
              />
            </div>
          </div>

          <div>
            <label class="block text-sm mb-1">Roles</label>
            <div class="flex flex-wrap gap-3">
              <label
                v-for="r in props.roles"
                :key="r"
                class="inline-flex items-center gap-2"
              >
                <input type="checkbox" :value="r" v-model="form.roles" />
                <span>{{ r }}</span>
              </label>
            </div>
            <p v-if="form.errors.roles" class="text-xs text-red-600">
              {{ form.errors.roles }}
            </p>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button
              type="button"
              class="rounded border px-3 py-2"
              @click="open = false"
              :disabled="form.processing"
            >
              Cancelar
            </button>
            <button
              type="submit"
              class="rounded bg-black text-white px-3 py-2"
              :disabled="form.processing"
            >
              {{ form.processing ? 'Guardando…' : 'Guardar' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
