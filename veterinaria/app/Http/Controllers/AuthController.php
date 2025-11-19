<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index(){
        $titulo_pagina = 'login de usuario';
        return view('modules.login.index', compact('titulo_pagina'));
    }

    public function logear(Request $request) {
        $credenciales = [
            'email' => $request->email,
            'password' => $request->password,
            'activo' => 1
        ];

        if (\Illuminate\Support\Facades\Auth::attempt($credenciales)) {
            return redirect()->route('home');
        }

        return back()->withErrors(['error' => 'Usuario inactivo o credenciales inválidas']);
    }

    public function home(){
        $titulo_pagina = 'home de usuario';
        return view('modules.home.home', compact('titulo_pagina'));
    }

    public function usuarios() {
        $usuarios = \App\Models\User::all();
        return view('modules.usuarios.index', compact('usuarios'));
    }

    public function edit($id)
    {
        $usuario = \App\Models\User::findOrFail($id);
        return view('modules.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = \App\Models\User::findOrFail($id);
        $usuario->name = $request->name;
        $usuario->email = $request->email;

        if ($request->password != null && $request->password != '') {
            $usuario->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $usuario->save();
        return redirect()->route('usuarios');
    }

    public function toggle($id)
    {
        $usuario = \App\Models\User::findOrFail($id);
        $usuario->activo = !$usuario->activo;
        $usuario->save();

        return response()->json(['success' => true, 'activo' => $usuario->activo]);
    }

    public function logout() {
        \Illuminate\Support\Facades\Session::flush();
        \Illuminate\Support\Facades\Auth::logout();
        return redirect()->route('login');
    }
}
