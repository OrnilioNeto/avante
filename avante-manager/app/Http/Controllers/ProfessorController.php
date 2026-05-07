<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Filial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfessorController extends Controller
{
    public function index()
    {
        $query = User::where('role', 'professor')->with('filial');

        if (Auth::user()?->isProfessor()) {
            $query->where('filial_id', Auth::user()->filial_id);
        }

        $professores = $query->get();
        return view('professors.index', compact('professores'));
    }

    public function create()
    {
        $this->ensureAdmin();
        $filials = Filial::all();
        return view('professors.create', compact('filials'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:20|unique:users,cpf',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'faixa' => 'required|string|max:50',
            'grau' => 'required|integer|min:0|max:20',
            'password' => 'required|string|min:6|confirmed',
            'filial_id' => 'nullable|exists:filials,id',
        ]);

        $data['role'] = 'professor';
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('professors.index');
    }

    public function edit(User $professor)
    {
        $this->ensureAdmin();
        $filials = Filial::all();
        return view('professors.edit', compact('professor', 'filials'));
    }

    public function update(Request $request, User $professor)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:20|unique:users,cpf,' . $professor->id,
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email,' . $professor->id,
            'faixa' => 'required|string|max:50',
            'grau' => 'required|integer|min:0|max:20',
            'filial_id' => 'nullable|exists:filials,id',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $professor->update($data);
        return redirect()->route('professors.index');
    }

    public function destroy(User $professor)
    {
        $this->ensureAdmin();
        $professor->delete();
        return redirect()->route('professors.index');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Apenas administradores podem gerenciar professores.');
        }
    }
}
