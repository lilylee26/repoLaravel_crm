<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q',''));

        $permissions = Permission::query()
            ->when($q, fn($qry)=>$qry->where('name','like',"%{$q}%"))
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        return view('permissions.index', compact('permissions','q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:permissions,name'],
        ]);

        Permission::create(['name'=>$data['name']]);

        return back()->with('ok','Permiso creado.');
    }

    public function update(Request $request, Permission $permission)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100', Rule::unique('permissions','name')->ignore($permission->id)],
        ]);

        $permission->name = $data['name'];
        $permission->save();

        return back()->with('ok','Permiso actualizado.');
    }

    public function destroy(Permission $permission)
    {
        // Evita borrar si está asignado; opcional:
        if ($permission->roles()->exists()) {
            return back()->with('error','No puedes eliminar un permiso en uso por algún rol.');
        }

        $permission->delete();
        return back()->with('ok','Permiso eliminado.');
    }
}
