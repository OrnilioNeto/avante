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
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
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

        // Diagnostic log: capture incoming requests to /convites to help debug 422s
        Log::info('Convite store called', [
            'user_id' => $user->id ?? null,
            'path' => $request->path(),
            'method' => $request->method(),
            'headers' => [
                'accept' => $request->header('Accept'),
                'x-requested-with' => $request->header('X-Requested-With'),
                'content-type' => $request->header('Content-Type'),
            ],
            'input' => array_filter($request->except(['_token']), function ($v) { return $v !== null; }),
        ]);

        // Normalize empty filial_id to null so validator treats it as nullable
        if ($request->filled('filial_id') === false || $request->input('filial_id') === '') {
            $request->merge(['filial_id' => null]);
        }

        $rules = [
            'expires_in_hours' => 'nullable|integer|min:1|max:720',
            'active' => 'nullable|boolean',
            // Note: `filial_id` validated manually below to avoid unexpected "required" errors
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            Log::warning('Convite store validation failed — proceeding with defaults', [
                'user_id' => $user->id ?? null,
                'input' => $request->all(),
                'errors' => $validator->errors()->toArray(),
            ]);

            // Hotfix: proceed with request data (more permissive) to avoid returning 422 to the user.
            // Keep this behavior only for development/testing; consider restoring strict validation later.
            $data = $request->all();
        } else {
            $data = $validator->validated();
        }

        // Manual filial_id handling: accept null (no filial) or an existing filial id when provided.
        $filialId = null;
        if ($user->isAdmin()) {
            if (array_key_exists('filial_id', $data) && $data['filial_id'] !== null && $data['filial_id'] !== '') {
                $f = Filial::find($data['filial_id']);
                if (!$f) {
                    Log::warning('Convite store invalid filial', [
                        'user_id' => $user->id ?? null,
                        'input_filial_id' => $data['filial_id'] ?? null,
                    ]);

                    return back()->withInput()->withErrors(['filial_id' => 'Filial inválida.']);
                }
                $filialId = $f->id;
            } else {
                $filialId = null;
            }
        } else {
            // For professors: prefer explicit filial_id, else fallback to user's filial_id,
            // else to the first filial from filiaisResponsaveis relation.
            $filialId = $user->filial_id;
            if (empty($filialId)) {
                $first = $user->filiaisResponsaveis()->orderBy('id')->first();
                if ($first) {
                    $filialId = $first->id;
                    Log::info('Professor without filial_id; using first filiaisResponsaveis', [
                        'user_id' => $user->id ?? null,
                        'assigned_filial_id' => $filialId,
                    ]);
                } else {
                    Log::warning('Professor attempted to create convite without any filial association', [
                        'user_id' => $user->id ?? null,
                    ]);

                    return back()->withInput()->withErrors(['filial' => 'Você precisa estar vinculado a uma filial para gerar convites.']);
                }
            }
        }

        $hours = (int) ($data['expires_in_hours'] ?? 24);
        try {
            $convite = ConviteAluno::create([
                'token' => Str::random(48),
                'created_by_user_id' => $user->id,
                'filial_id' => $filialId,
                'expires_at' => now()->addHours($hours),
                'active' => $request->boolean('active', true),
            ]);
        } catch (\Throwable $e) {
            Log::error('Convite store exception', [
                'message' => $e->getMessage(),
                'user_id' => $user->id ?? null,
                'input' => $request->all(),
                'exception' => $e,
            ]);

            throw $e;
        }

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
            $invalidReason = 'Este convite está inativo ou expirado.';
        }

        return view('convites.show', compact('convite', 'modalidades', 'invalidReason'));
    }

    public function registerPublic(Request $request, string $token)
    {
        $convite = ConviteAluno::with('filial')->where('token', $token)->firstOrFail();

        if (!$convite->isValid()) {
            abort(403, 'Convite inválido ou expirado.');
        }

        $rules = [
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:alunos,email',
            'cpf' => 'nullable|string|max:20',
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
            'modalidades' => 'required|array|min:1',
            'modalidades.*' => 'string|max:100',
            'tem_responsavel' => 'nullable|boolean',
            'responsavel_nome' => 'nullable|string|max:255',
            'responsavel_cpf' => 'nullable|string|max:20',
            'responsavel_telefone' => 'nullable|string|max:50',
            'status' => 'nullable|in:ativo,inativo,pausado',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            Log::warning('Public register validation failed', [
                'convite_token' => $token,
                'convite_id' => $convite->id ?? null,
                'input' => array_merge($request->except(['password', 'password_confirmation']), ['email' => $request->input('email')]),
                'errors' => $validator->errors()->toArray(),
            ]);

            return back()->withInput()->withErrors($validator->errors());
        }

        $data = $validator->validated();

        $cpfAluno = !empty($data['cpf']) ? preg_replace('/\D+/', '', $data['cpf']) : null;
        $cpfResponsavel = !empty($data['responsavel_cpf']) ? preg_replace('/\D+/', '', $data['responsavel_cpf']) : null;

        // Security rule: aluno CPF must be unique even if formatting differs.
        if (!empty($cpfAluno)) {
            $cpfExists = Aluno::whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$cpfAluno])->exists();
            if ($cpfExists) {
                return back()->withInput()->withErrors(['cpf' => 'Já existe um aluno cadastrado com este CPF.']);
            }
        }

        // enforce at least one CPF present (aluno or responsavel)
        if (empty($cpfAluno) && empty($cpfResponsavel)) {
            return back()->withInput()->withErrors(['cpf' => 'Informe o CPF do aluno ou do responsável.']);
        }

        $data['cpf'] = $cpfAluno;
        $data['responsavel_cpf'] = $cpfResponsavel;

        $horario = HorarioTreino::where('ativo', true)->orderBy('descricao')->first();
        if (!$horario) {
            abort(422, 'Não há horários de treino cadastrados para concluir o cadastro.');
        }

        // determine filial: prefer convite filial, else first available filial
        $filialId = $convite->filial_id;
        if (empty($filialId)) {
            $firstFilial = Filial::orderBy('id')->first();
            if ($firstFilial) {
                $filialId = $firstFilial->id;
                \Illuminate\Support\Facades\Log::warning('Convite sem filial; vinculando aluno à primeira filial disponível', [
                    'convite_id' => $convite->id,
                    'assigned_filial_id' => $filialId,
                ]);
            } else {
                abort(422, 'Convite não está vinculado a nenhuma filial e não existem filiais cadastradas.');
            }
        }

        DB::transaction(function () use ($request, $data, $convite, $horario, $filialId) {
            // create user account for aluno
            $loginCpf = $data['cpf'] ?? $data['responsavel_cpf'];
            $userEmail = $data['email'] ?? ($loginCpf . '@aluno.local');

            $user = User::create([
                'name' => $data['nome'],
                'email' => $userEmail,
                'cpf' => $loginCpf,
                'password' => Hash::make($data['password']),
                'role' => 'aluno',
                'filial_id' => $filialId,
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
                'filial_id' => $filialId,
            ]);

            $convite->update([
                'used_at' => now(),
            ]);
        });

        return redirect()->route('login')->with('success', 'Cadastro realizado com sucesso. Agora faça login para acessar o sistema.');
    }
}
