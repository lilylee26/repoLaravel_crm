<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $users = User::query()
            ->when($q, fn($x) => $x->where('name','like',"%$q%")
                                   ->orWhere('email','like',"%$q%"))
            ->with('roles')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users','q'));
    }

    public function create()
    {
        $roles = Role::pluck('name','id'); // ['1'=>'admin', ...]
        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => $request->password, // se castea a hashed en el modelo
        ]);
        $user->syncRoles($request->roles ?? []);

        return redirect()->route('users.index')->with('ok','Usuario creado');
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name','id');
        $userRoles = $user->roles()->pluck('id')->toArray();
        return view('users.edit', compact('user','roles','userRoles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());
        $user->syncRoles($request->roles ?? []);
        return redirect()->route('users.index')->with('ok','Usuario actualizado');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error','No puedes eliminarte a ti mismo.');
        }
        $user->delete();
        return back()->with('ok','Usuario eliminado');
    }
}
