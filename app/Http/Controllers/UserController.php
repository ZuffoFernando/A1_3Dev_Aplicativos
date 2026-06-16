<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::with('perfil')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('users.create', [
            'perfis' => Perfil::orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'perfil_id' => 'required|exists:perfis,id',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'email.unique' => 'Já existe usuário com este e-mail.',
            'password.required' => 'A senha é obrigatória.',
            'perfil_id.required' => 'Selecione um perfil.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'perfil_id' => $request->perfil_id,
        ]);

        return redirect('/users')->with('success', 'Usuário cadastrado com sucesso.');
    }
}
