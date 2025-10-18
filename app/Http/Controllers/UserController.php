<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q    = trim($request->get('q', ''));
        $role = trim($request->get('role', ''));

        $users = User::query()
            ->when($q, function ($qry) use ($q) {
                $qry->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($role, function ($qry) use ($role) {
                $qry->whereHas('roles', fn($r) => $r->where('name', $role));
            })
            ->with('roles')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::pluck('name')->toArray(); // ['admin','gerente','empleado',…]

        return view('users.index', compact('users', 'q', 'role', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', 'string', Rule::exists('roles', 'name')],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->syncRoles([$data['role']]);

        return back()->with('ok', 'Usuario creado correctamente.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role'     => ['required', 'string', Rule::exists('roles', 'name')],
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $user->syncRoles([$data['role']]);

        return back()->with('ok', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        // Seguridad básica: evita borrarte a ti mismo o un super admin fijo
        if (auth()->id() === $user->id || $user->email === 'admin@admin.com') {
            return back()->with('error', 'No puedes eliminar este usuario.');
        }

        $user->delete();
        return back()->with('ok', 'Usuario eliminado.');
    }

    // Opcional: exportación rápida a CSV
    public function export(Request $request): StreamedResponse
    {
        $fileName = 'usuarios.csv';

        $q    = trim($request->get('q', ''));
        $role = trim($request->get('role', ''));

        $rows = User::query()
            ->when($q, fn($qry) => $qry->where(fn($s) => $s->where('name','like',"%{$q}%")->orWhere('email','like',"%{$q}%")))
            ->when($role, fn($qry) => $qry->whereHas('roles', fn($r) => $r->where('name',$role)))
            ->with('roles')
            ->orderBy('name')
            ->get()
            ->map(fn($u) => [
                'Nombre' => $u->name,
                'Email'  => $u->email,
                'Rol'    => $u->roles->pluck('name')->implode('|'),
            ]);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // BOM para Excel
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Nombre', 'Email', 'Rol']);
            foreach ($rows as $r) fputcsv($out, $r);
            fclose($out);
        }, 200, $headers);
    }
}
