<?php

namespace App\Http\Controllers;

use App\Models\GaleriaFoto;
use App\Models\User;
use App\Support\ImagemOtimizador;
use App\Support\PresencaService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GaleriaController extends Controller
{
    public function __construct(private PresencaService $presencaService)
    {
    }

    public function index(Request $request)
    {
        $user = $this->usuarioStaff();
        $filiais = $this->presencaService->filiaisPermitidas($user);
        $hoje = $this->presencaService->hoje();

        $query = GaleriaFoto::query()
            ->with(['filial', 'enviadoPor'])
            ->orderByDesc('data')
            ->orderByDesc('id');

        if (!$user->isAdmin()) {
            $ids = $filiais->pluck('id')->all();
            if (empty($ids)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('filial_id', $ids);
            }
        }

        if ($request->filled('filial_id')) {
            $filialFiltro = (int) $request->input('filial_id');
            if ($this->presencaService->podeGerenciarFilial($user, $filialFiltro)) {
                $query->where('filial_id', $filialFiltro);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('data')) {
            $query->whereDate('data', (string) $request->input('data'));
        }

        $fotos = $query->limit(200)->get();

        return view('galeria.index', [
            'filiais' => $filiais,
            'fotos' => $fotos,
            'hoje' => $hoje,
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->usuarioStaff();

        $data = $request->validate([
            'filial_id' => ['required', 'integer', Rule::exists('filials', 'id')],
            'data' => ['required', 'date_format:Y-m-d'],
            'legenda' => ['nullable', 'string', 'max:255'],
            'fotos' => ['required', 'array', 'min:1', 'max:12'],
            'fotos.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'reconhecimentos' => ['nullable', 'string', 'max:50000'],
        ], [
            'filial_id.required' => 'Selecione a unidade.',
            'data.required' => 'Informe a data das fotos.',
            'fotos.required' => 'Selecione pelo menos uma foto.',
            'fotos.max' => 'Envie no máximo 12 fotos por vez.',
            'fotos.*.image' => 'Todos os arquivos precisam ser imagens.',
            'fotos.*.mimes' => 'Use imagens JPG, PNG ou WEBP.',
            'fotos.*.max' => 'Cada foto pode ter no máximo 10 MB.',
        ]);

        $filialId = (int) $data['filial_id'];
        if (!$this->presencaService->podeGerenciarFilial($user, $filialId)) {
            abort(403, 'Você não tem acesso a esta unidade.');
        }

        $legenda = trim((string) ($data['legenda'] ?? ''));
        $legenda = $legenda !== '' ? $legenda : null;
        $dataYmd = $data['data'];
        $arquivos = $request->file('fotos', []);
        $reconhecimentos = $this->decodificarReconhecimentos($request->input('reconhecimentos'));
        $salvas = [];
        $fotosCriadas = [];

        try {
            DB::transaction(function () use ($arquivos, $filialId, $dataYmd, $legenda, $user, &$salvas, &$fotosCriadas) {
                foreach ($arquivos as $indice => $arquivo) {
                    if (!$arquivo instanceof UploadedFile || !$arquivo->isValid()) {
                        continue;
                    }

                    [$binario, $extensao] = ImagemOtimizador::processar($arquivo);
                    $nomeArquivo = Str::uuid()->toString() . '.' . $extensao;
                    $pasta = 'galeria/' . $filialId . '/' . $dataYmd;
                    $caminho = $pasta . '/' . $nomeArquivo;

                    Storage::disk('public')->put($caminho, $binario);
                    $salvas[] = $caminho;

                    $fotosCriadas[$indice] = GaleriaFoto::create([
                        'filial_id' => $filialId,
                        'data' => $dataYmd,
                        'arquivo' => $caminho,
                        'nome_original' => $arquivo->getClientOriginalName(),
                        'legenda' => $legenda,
                        'enviado_por_user_id' => $user->id,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($salvas as $caminho) {
                Storage::disk('public')->delete($caminho);
            }
            Log::error('Falha ao salvar fotos da galeria', [
                'user_id' => $user->id,
                'filial_id' => $filialId,
                'erro' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'fotos' => 'Não foi possível salvar as fotos. Verifique o armazenamento e tente novamente.',
            ])->withInput();
        }

        $marcados = 0;
        $ignorados = 0;
        $listasFechadas = 0;
        if (!empty($reconhecimentos)) {
            foreach ($fotosCriadas as $indice => $fotoCriada) {
                $matches = $reconhecimentos[$indice] ?? $reconhecimentos[(string) $indice] ?? [];
                if (!is_array($matches) || empty($matches)) {
                    continue;
                }
                try {
                    $resultado = $this->presencaService->marcarPresencasPorFoto($fotoCriada, $matches, $user);
                    $marcados += count($resultado['marcados'] ?? []);
                    $ignorados += (int) ($resultado['ignorados'] ?? 0);
                    $listasFechadas += (int) ($resultado['listas_fechadas'] ?? 0);
                } catch (\Throwable $e) {
                    Log::warning('Falha ao marcar presenças por reconhecimento facial', [
                        'foto_id' => $fotoCriada->id,
                        'erro' => $e->getMessage(),
                    ]);
                }
            }
        }

        $quantidade = count($salvas);
        $mensagem = $quantidade . ' foto' . ($quantidade === 1 ? '' : 's') . ' enviada' . ($quantidade === 1 ? '' : 's') . ' para a galeria.';
        if ($marcados > 0) {
            $mensagem .= ' ' . $marcados . ' presença' . ($marcados === 1 ? '' : 's') . ' marcada' . ($marcados === 1 ? '' : 's') . ' automaticamente por reconhecimento facial.';
        }
        if ($listasFechadas > 0) {
            $mensagem .= ' ' . $listasFechadas . ' não marcada' . ($listasFechadas === 1 ? '' : 's') . ' porque a lista está fechada.';
        } elseif ($ignorados > 0 && $marcados === 0) {
            $mensagem .= ' Nenhuma presença nova foi marcada (alunos já presentes ou sem cadastro válido).';
        }

        return redirect()
            ->route('galeria.index', ['filial_id' => $filialId, 'data' => $dataYmd])
            ->with('success', $mensagem);
    }

    private function decodificarReconhecimentos($raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function destroy(GaleriaFoto $foto)
    {
        $user = $this->usuarioStaff();
        if (!$this->presencaService->podeGerenciarFilial($user, (int) $foto->filial_id)) {
            abort(403, 'Você não tem acesso a esta foto.');
        }

        Storage::disk('public')->delete($foto->arquivo);
        $foto->delete();

        return back()->with('success', 'Foto removida da galeria.');
    }

    /**
     * Entrega a imagem para o carrossel/página de alunos com verificação de acesso.
     */
    public function foto(GaleriaFoto $foto)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        if ($user->isAluno()) {
            $aluno = $user->alunoVinculado();
            if (!$aluno || (int) $aluno->filial_id !== (int) $foto->filial_id) {
                abort(403);
            }
        } elseif ($user->isAdmin() || $user->isProfessor()) {
            if (!$this->presencaService->podeGerenciarFilial($user, (int) $foto->filial_id)) {
                abort(403);
            }
        } else {
            abort(403);
        }

        if (!Storage::disk('public')->exists($foto->arquivo)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($foto->arquivo), [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    private function usuarioStaff(): User
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403, 'Apenas administradores e professores podem gerenciar a galeria de fotos.');
        }

        return $user;
    }
}
