<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function index(): View
    {
        return view('perfis.index', [
            'perfis' => Perfil::orderBy('nome')->get(),
        ]);
    }

    public function create(): View
    {
        return view('perfis.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome' => 'required|max:255|unique:perfis,nome',
            'descricao' => 'nullable|max:255',
        ], [
            'nome.required' => 'O nome do perfil é obrigatório.',
            'nome.unique' => 'Este perfil já existe.',
        ]);

        Perfil::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
        ]);

        return redirect('/perfis')->with('success', 'Perfil cadastrado com sucesso.');
    }
}
