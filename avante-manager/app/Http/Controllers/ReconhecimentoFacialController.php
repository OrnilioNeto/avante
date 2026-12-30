<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\AlunoFace;
use App\Models\Scopes\FilterByFilialScope;
use App\Models\User;
use App\Support\ImagemOtimizador;
use App\Support\PresencaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReconhecimentoFacialController extends Controller
{
    public function __construct(private PresencaService $presencaService)
    {
    }

    public function store(Request $request, string $aluno)
    {
        $user = $this->usuarioStaff();
        $registroAluno = $this->buscarAluno($aluno);
        $this->garantirAcessoUnidade($user, (int) $registroAluno->filial_id);

        $data = $request->validate([
            'foto' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'descriptor' => ['required', 'string'],
            'consentimento' => ['accepted'],
        ], [
            'foto.required' => 'Selecione uma foto frontal do aluno.',
            'foto.image' => 'Envie uma imagem válida.',
            'foto.mimes' => 'Use imagens JPG, PNG ou WEBP.',
            'foto.max' => 'A foto pode ter no máximo 10 MB.',
            'descriptor.required' => 'Não foi possível calcular o rosto. Tente novamente.',
            'consentimento.accepted' => 'É necessário confirmar a autorização do aluno/responsável para usar o reconhecimento facial.',
        ]);

        $descriptor = json_decode((string) $data['descriptor'], true);
        if (!is_array($descriptor) || count($descriptor) !== 128) {
            return back()->withErrors([
                'foto' => 'Não foi possível calcular o rosto. Use uma foto nítida, frontal e com apenas um aluno.',
            ])->withInput();
        }

        $limpos = [];
        foreach ($descriptor as $valor) {
            if (!is_numeric($valor) || !is_finite((float) $valor)) {
                return back()->withErrors(['foto' => 'Assinatura facial inválida. Tente novamente.'])->withInput();
            }
            $limpos[] = round((float) $valor, 6);
        }

        try {
            [$binario, $extensao] = ImagemOtimizador::processar($request->file('foto'), 900, 82);
            $pasta = 'reconhecimento-facial/' . $registroAluno->filial_id . '/' . $registroAluno->id;
            $caminho = $pasta . '/' . Str::uuid()->toString() . '.' . $extensao;
            Storage::disk('public')->put($caminho, $binario);
        } catch (\Throwable $e) {
            return back()->withErrors([
                'foto' => 'Não foi possível salvar a foto de referência. Tente novamente.',
            ])->withInput();
        }

        $faceAnterior = AlunoFace::query()->where('aluno_id', $registroAluno->id)->first();
        if ($faceAnterior && $faceAnterior->foto_arquivo && $faceAnterior->foto_arquivo !== $caminho) {
            Storage::disk('public')->delete($faceAnterior->foto_arquivo);
        }

        AlunoFace::query()->updateOrCreate(
            ['aluno_id' => $registroAluno->id],
            [
                'descriptor' => $limpos,
                'foto_arquivo' => $caminho,
                'ativo' => true,
                'consentimento_aceito_em' => now(),
                'registrado_por_user_id' => $user->id,
            ]
        );

        return back()->with('success', 'Reconhecimento facial cadastrado para ' . $registroAluno->nome . '.');
    }

    public function destroy(string $aluno)
    {
        $registroAluno = $this->buscarAluno($aluno);
        $user = Auth::user();
        if (!$user || !$this->podeAcessarAluno($user, $registroAluno)) {
            abort(403, 'Sem permissão para remover os dados faciais.');
        }

        $face = AlunoFace::query()->where('aluno_id', $registroAluno->id)->first();
        if ($face) {
            if ($face->foto_arquivo) {
                Storage::disk('public')->delete($face->foto_arquivo);
            }
            $face->delete();
        }

        return back()->with('success', 'Dados de reconhecimento facial removidos.');
    }

    public function foto(string $aluno)
    {
        $registroAluno = $this->buscarAluno($aluno);
        $user = Auth::user();
        if (!$user || !$this->podeAcessarAluno($user, $registroAluno)) {
            abort(403);
        }

        $face = AlunoFace::query()->where('aluno_id', $registroAluno->id)->first();
        if (!$face || !$face->foto_arquivo || !Storage::disk('public')->exists($face->foto_arquivo)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($face->foto_arquivo), [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    /**
     * Lista as assinaturas faciais ativas dos alunos de uma unidade para o navegador
     * do professor comparar ao enviar fotos na Galeria.
     */
    public function descritores(Request $request)
    {
        $user = $this->usuarioStaff();
        $data = $request->validate([
            'filial_id' => ['required', 'integer'],
        ]);

        $filialId = (int) $data['filial_id'];
        if (!$this->presencaService->podeGerenciarFilial($user, $filialId)) {
            abort(403, 'Você não tem acesso a esta unidade.');
        }

        $faces = AlunoFace::query()
            ->with('aluno')
            ->where('ativo', true)
            ->whereNotNull('consentimento_aceito_em')
            ->get();

        $alunos = $faces
            ->filter(function (AlunoFace $face) use ($filialId) {
                return $face->aluno
                    && (int) $face->aluno->filial_id === $filialId
                    && $face->aluno->status === 'ativo'
                    && is_array($face->descriptor)
                    && count($face->descriptor) === 128;
            })
            ->map(function (AlunoFace $face) {
                return [
                    'id' => $face->aluno->id,
                    'nome' => $face->aluno->nome,
                    'descriptor' => $face->descriptor,
                ];
            })
            ->values();

        return response()->json(['alunos' => $alunos]);
    }

    private function podeAcessarAluno(User $user, Aluno $aluno): bool
    {
        if ($user->isAdmin() || $user->isProfessor()) {
            return $this->presencaService->podeGerenciarFilial($user, (int) $aluno->filial_id);
        }
        if ($user->isAluno()) {
            $alunoVinculado = $user->alunoVinculado();

            return $alunoVinculado && (int) $alunoVinculado->id === (int) $aluno->id;
        }

        return false;
    }

    private function usuarioStaff(): User
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403, 'Apenas administradores e professores podem cadastrar reconhecimento facial.');
        }

        return $user;
    }

    private function buscarAluno(string $aluno): Aluno
    {
        $registro = Aluno::query()
            ->withoutGlobalScope(FilterByFilialScope::class)
            ->find($aluno);

        if (!$registro) {
            abort(404);
        }

        return $registro;
    }

    private function garantirAcessoUnidade(User $user, int $filialId): void
    {
        if (!$this->presencaService->podeGerenciarFilial($user, $filialId)) {
            abort(403, 'Você não tem acesso a este aluno.');
        }
    }
}
