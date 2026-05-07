<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\ConviteAluno;
use App\Models\Filial;
use App\Models\HorarioTreino;
use App\Models\Modalidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ConviteAlunoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        $convitesQuery = ConviteAluno::with(['filial', 'createdBy'])->orderByDesc('id');

        if ($user->isProfessor() && $user->filial_id) {
            $convitesQuery->where(function ($query) use ($user) {
                $query->where('filial_id', $user->filial_id)
                    ->orWhere('created_by_user_id', $user->id);
            });
        }

        $convites = $convitesQuery->get();
        $filiais = $user->isAdmin() ? Filial::orderBy('nome')->get() : collect([$user->filial])->filter();

        return view('convites.index', compact('convites', 'filiais'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        $data = $request->validate([
            'expires_in_hours' => 'nullable|integer|min:1|max:720',
            'active' => 'nullable|boolean',
            'filial_id' => $user->isAdmin() ? 'required|exists:filials,id' : 'nullable|exists:filials,id',
        ]);

        $filialId = $user->isAdmin() ? $data['filial_id'] : $user->filial_id;
        if (!$filialId) {
            abort(422, 'Selecione uma filial válida para gerar o convite.');
        }

        $hours = (int) ($data['expires_in_hours'] ?? 24);
        $convite = ConviteAluno::create([
            'token' => Str::random(48),
            'created_by_user_id' => $user->id,
            'filial_id' => $filialId,
            'expires_at' => now()->addHours($hours),
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('convites.index')->with('success', 'Convite gerado com sucesso.');
    }

    public function toggle(ConviteAluno $convite)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        if ($user->isProfessor() && $convite->filial_id !== $user->filial_id) {
            abort(403);
        }

        $convite->update(['active' => !$convite->active]);

        return redirect()->route('convites.index')->with('success', 'Status do convite atualizado.');
    }

    public function destroy(ConviteAluno $convite)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        if ($user->isProfessor() && $convite->filial_id !== $user->filial_id) {
            abort(403);
        }

        $convite->delete();

        return redirect()->route('convites.index')->with('success', 'Convite removido.');
    }

    public function showPublic(string $token)
    {
        $convite = ConviteAluno::with(['filial', 'createdBy'])->where('token', $token)->first();
        $modalidades = Modalidade::where('ativo', true)->orderBy('nome')->get();

        $invalidReason = null;
        if (!$convite) {
            $invalidReason = 'Convite não encontrado.';
        } elseif (!$convite->isValid()) {
            $invalidReason = $convite->used_at ? 'Este convite já foi utilizado.' : 'Este convite está inativo ou expirado.';
        }

        return view('convites.show', compact('convite', 'modalidades', 'invalidReason'));
    }

    public function registerPublic(Request $request, string $token)
    {
        $convite = ConviteAluno::with('filial')->where('token', $token)->firstOrFail();

        if (!$convite->isValid()) {
            abort(403, 'Convite inválido ou expirado.');
        }

        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:alunos,email',
            'cpf' => 'nullable|string|max:20|unique:alunos,cpf',
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
            'modalidades' => 'required|array|min:1',
            'modalidades.*' => 'string|max:100',
            'tem_responsavel' => 'nullable|boolean',
            'responsavel_nome' => 'nullable|string|max:255',
            'responsavel_cpf' => 'nullable|string|max:20',
            'responsavel_telefone' => 'nullable|string|max:50',
            'status' => 'nullable|in:ativo,inativo,pausado',
        ]);

        // enforce at least one CPF present (aluno or responsavel)
        if (empty($request->input('cpf')) && empty($request->input('responsavel_cpf'))) {
            return back()->withInput()->withErrors(['cpf' => 'Informe o CPF do aluno ou do responsável.']);
        }

        $horario = HorarioTreino::where('ativo', true)->orderBy('descricao')->first();
        if (!$horario) {
            abort(422, 'Não há horários de treino cadastrados para concluir o cadastro.');
        }

        DB::transaction(function () use ($request, $data, $convite, $horario) {
            // create user account for aluno
            $loginCpf = $data['cpf'] ?? $data['responsavel_cpf'];
            $userEmail = $data['email'] ?? ($loginCpf . '@aluno.local');

            $user = User::create([
                'name' => $data['nome'],
                'email' => $userEmail,
                'cpf' => $loginCpf,
                'password' => Hash::make($data['password']),
                'role' => 'aluno',
                'filial_id' => $convite->filial_id,
            ]);

            $aluno = Aluno::create([
                'nome' => $data['nome'],
                'data_nascimento' => $data['data_nascimento'],
                'telefone' => $data['telefone'],
                'email' => $data['email'],
                'cpf' => $data['cpf'] ?? null,
                'data_inicio' => now()->toDateString(),
                'modalidades' => $data['modalidades'],
                'faixa' => 'branca',
                'grau' => 0,
                'dia_mensalidade' => 1,
                'valor_mensalidade' => 60,
                'data_ultima_graduacao' => null,
                'horario_treino_id' => $horario->id,
                'tem_responsavel' => $request->boolean('tem_responsavel'),
                'responsavel_nome' => $request->boolean('tem_responsavel') ? ($data['responsavel_nome'] ?? null) : null,
                'responsavel_cpf' => $request->boolean('tem_responsavel') ? ($data['responsavel_cpf'] ?? null) : null,
                'responsavel_telefone' => $request->boolean('tem_responsavel') ? ($data['responsavel_telefone'] ?? null) : null,
                'responsavel_telefone2' => null,
                'status' => 'ativo',
                'filial_id' => $convite->filial_id,
            ]);

            $convite->update([
                'used_at' => now(),
                'active' => false,
            ]);
        });

        return redirect()->route('login')->with('success', 'Cadastro realizado com sucesso. Agora faça login para acessar o sistema.');
    }
}
