<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $admins     = User::role('admin')->count();
        $gerentes   = User::role('gerente')->count();
        $empleados  = User::role('empleado')->count();

        $latestUsers = User::with('roles')->latest()->take(8)->get();

        return view('dashboard.index', compact(
            'totalUsers','admins','gerentes','empleados','latestUsers'
        ));
    }
}
