<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Filial;
use App\Support\GraduacaoFaixas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
        $request->merge([
            'faixa' => GraduacaoFaixas::normalizar($request->input('faixa')) ?? $request->input('faixa'),
        ]);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:20',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'faixa' => ['required', 'string', 'max:50', Rule::in(GraduacaoFaixas::valores())],
            'grau' => 'required|integer|min:0|max:20',
            'password' => 'required|string|min:6|confirmed',
            'filial_id' => 'nullable|exists:filials,id',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['cpf'] = $this->normalizeCpf($data['cpf']);
        $cpfExists = User::where('role', 'professor')
            ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$data['cpf']])
            ->exists();
        if ($cpfExists) {
            return back()->withInput()->withErrors(['cpf' => 'O CPF informado já está cadastrado.']);
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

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
        $request->merge([
            'faixa' => GraduacaoFaixas::normalizar($request->input('faixa')) ?? $request->input('faixa'),
        ]);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email,' . $professor->id,
            'faixa' => ['required', 'string', 'max:50', Rule::in(GraduacaoFaixas::valores())],
            'grau' => 'required|integer|min:0|max:20',
            'filial_id' => 'nullable|exists:filials,id',
            'password' => 'nullable|string|min:6|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // CPF is locked after the professor is created. Keep the original value on every update.
        $data['cpf'] = $professor->cpf;

        if (Auth::user()?->isProfessor()) {
            $data['filial_id'] = Auth::user()->filial_id;
        }

        if (empty($data['filial_id']) && !empty($professor->filial_id)) {
            $data['filial_id'] = $professor->filial_id;
        }

        if (empty($data['filial_id']) && $professor->filiaisResponsaveis()->exists()) {
            $data['filial_id'] = $professor->filiaisResponsaveis()->orderBy('filials.id')->value('filials.id');
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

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

    private function normalizeCpf(string $cpf): string
    {
        return preg_replace('/\D+/', '', $cpf) ?? $cpf;
    }
}
