<?php

namespace App\Http\Controllers;

use App\Models\Filial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FilialController extends Controller
{
    public function index()
    {
        $query = Filial::with('professoresResponsaveis');

        if (Auth::user()?->isProfessor()) {
            $query->where('id', Auth::user()->filial_id);
        }

        $filials = $query->get();
        return view('filials.index', compact('filials'));
    }

    public function create()
    {
        $this->ensureAdmin();
        $professores = User::where('role', 'professor')->orderBy('name')->get();
        return view('filials.create', compact('professores'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'is_filial' => 'nullable|boolean',
            'rua' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:20',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'cep' => 'nullable|string|max:20',
            'telefone' => 'nullable|string|max:50',
            'professores_responsaveis' => 'nullable|array',
            'professores_responsaveis.*' => 'exists:users,id',
            'status' => 'required|in:ativo,inativo',
        ]);

        $data['is_filial'] = $request->boolean('is_filial');

        $filial = Filial::create($data);
        $filial->professoresResponsaveis()->sync($request->input('professores_responsaveis', []));

        return redirect()->route('filials.index');
    }

    public function edit(Filial $filial)
    {
        $this->ensureAdmin();
        $professores = User::where('role', 'professor')->orderBy('name')->get();
        return view('filials.edit', compact('filial', 'professores'));
    }

    public function update(Request $request, Filial $filial)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'is_filial' => 'nullable|boolean',
            'rua' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:20',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'cep' => 'nullable|string|max:20',
            'telefone' => 'nullable|string|max:50',
            'professores_responsaveis' => 'nullable|array',
            'professores_responsaveis.*' => 'exists:users,id',
            'status' => 'required|in:ativo,inativo',
        ]);

        $data['is_filial'] = $request->boolean('is_filial');

        $filial->update($data);
        $filial->professoresResponsaveis()->sync($request->input('professores_responsaveis', []));

        return redirect()->route('filials.index');
    }

    public function destroy(Filial $filial)
    {
        $this->ensureAdmin();
        $filial->delete();
        return redirect()->route('filials.index');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Apenas administradores podem gerenciar academias.');
        }
    }
}
