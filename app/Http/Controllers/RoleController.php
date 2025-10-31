<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q',''));

        $roles = Role::query()
            ->when($q, fn($qry) => $qry->where('name','like',"%{$q}%"))
            ->withCount('users')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $permissions = Permission::orderBy('name')->get();

        return view('roles.index', compact('roles','permissions','q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:roles,name'],
        ]);

        Role::create(['name'=>$data['name']]);

        return back()->with('ok','Rol creado.');
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100', Rule::unique('roles','name')->ignore($role->id)],
        ]);

        // evita que el admin cambie a vacío o algo raro
        if ($role->name === 'admin' && $data['name'] !== 'admin') {
            return back()->with('error','El rol admin no puede renombrarse.');
        }

        $role->name = $data['name'];
        $role->save();

        return back()->with('ok','Rol actualizado.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'admin') {
            return back()->with('error','No puedes eliminar el rol admin.');
        }

        if ($role->users()->exists()) {
            return back()->with('error','No puedes eliminar un rol con usuarios asignados.');
        }

        $role->delete();
        return back()->with('ok','Rol eliminado.');
    }

    public function syncPermissions(Request $request, Role $role)
    {
        if ($role->name === 'admin') {
            // El admin por diseño puede tener todos los permisos, pero permitimos sincronizar si quieres
        }

        $data = $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['string','exists:permissions,name'],
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        return back()->with('ok','Permisos actualizados para el rol.');
    }
}
