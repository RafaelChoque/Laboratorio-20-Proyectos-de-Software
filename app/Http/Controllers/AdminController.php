<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.dashboard', compact('users'));
    }

    public function store(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'ci' => 'required|string|max:20|unique:users',
            'email' => 'required|string|unique:users',
            'password' => 'required|string|min:4',
            'role' => 'required|in:admin,user',
        ], [
            'ci.unique' => 'Este Carnet de Identidad ya está registrado.',
            'email.unique' => 'Este Nombre de Usuario ya está en uso.',
            'password.min' => 'La contraseña debe tener al menos 4 caracteres.'
        ]);

        User::create([
            'name' => $request->name,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'ci' => $request->ci,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $user)
    {
        return view('admin.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'ci' => 'required|string|max:20|unique:users,ci,' . $user->id,
            'email' => 'required|string|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
        ], [
            'ci.unique' => 'Este Carnet de Identidad ya está registrado.',
            'email.unique' => 'Este Nombre de Usuario ya está en uso.'
        ]);

        $user->update([
            'name' => $request->name,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'ci' => $request->ci,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Usuario actualizado con éxito.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'No puedes eliminar tu propia cuenta de administrador.']);
        }

        $user->delete();
        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}
