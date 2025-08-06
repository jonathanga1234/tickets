<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        
        $usuarios = User::with('role')
        ->where('id', '!=', auth()->id())
        ->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
     
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            
        ]);
       
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
            'role' => $request->role_id,
            'is_active' => 1
        ]);
  
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente');
    }
    public function toggleEstado(User $usuario)
{
    $usuario->is_active = !$usuario->is_active;
    $usuario->save();

    return redirect()->route('usuarios.index')->with('success', 'Estado de usuario actualizado.');
}
}
