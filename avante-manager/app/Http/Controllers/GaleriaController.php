<?php

namespace App\Http\Controllers;

use App\Models\Filial;
use App\Models\GaleriaFoto;
use App\Models\User;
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
        $salvas = [];

        try {
            DB::transaction(function () use ($arquivos, $filialId, $dataYmd, $legenda, $user, &$salvas) {
                foreach ($arquivos as $arquivo) {
                    if (!$arquivo instanceof UploadedFile || !$arquivo->isValid()) {
                        continue;
                    }

                    [$binario, $extensao] = $this->processarImagem($arquivo);
                    $nomeArquivo = Str::uuid()->toString() . '.' . $extensao;
                    $pasta = 'galeria/' . $filialId . '/' . $dataYmd;
                    $caminho = $pasta . '/' . $nomeArquivo;

                    Storage::disk('public')->put($caminho, $binario);
                    $salvas[] = $caminho;

                    GaleriaFoto::create([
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

        $quantidade = count($salvas);

        return redirect()
            ->route('galeria.index', ['filial_id' => $filialId, 'data' => $dataYmd])
            ->with('success', $quantidade . ' foto' . ($quantidade === 1 ? '' : 's') . ' enviada' . ($quantidade === 1 ? '' : 's') . ' para a galeria.');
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

    /**
     * Redimensiona/comprime a imagem para JPEG (até 1600px) quando o GD está disponível.
     * Se não for possível processar, salva o arquivo original.
     *
     * @return array{0: string, 1: string}
     */
    private function processarImagem(UploadedFile $arquivo): array
    {
        $extensaoOriginal = strtolower((string) $arquivo->getClientOriginalExtension());
        if (!in_array($extensaoOriginal, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extensaoOriginal = 'jpg';
        }
        if ($extensaoOriginal === 'jpeg') {
            $extensaoOriginal = 'jpg';
        }

        try {
            if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
                $conteudo = file_get_contents($arquivo->getRealPath());
                if ($conteudo !== false) {
                    $imagem = @imagecreatefromstring($conteudo);
                    if ($imagem !== false) {
                        $largura = imagesx($imagem);
                        $altura = imagesy($imagem);
                        $maximo = 1600;
                        $escala = min(1, $maximo / max(1, $largura), $maximo / max(1, $altura));
                        $novaLargura = max(1, (int) round($largura * $escala));
                        $novaAltura = max(1, (int) round($altura * $escala));

                        $destino = imagecreatetruecolor($novaLargura, $novaAltura);
                        $fundo = imagecolorallocate($destino, 255, 255, 255);
                        imagefilledrectangle($destino, 0, 0, $novaLargura, $novaAltura, $fundo);
                        imagecopyresampled(
                            $destino,
                            $imagem,
                            0,
                            0,
                            0,
                            0,
                            $novaLargura,
                            $novaAltura,
                            $largura,
                            $altura
                        );

                        ob_start();
                        imagejpeg($destino, null, 82);
                        $saida = ob_get_clean();

                        imagedestroy($imagem);
                        imagedestroy($destino);

                        if (is_string($saida) && $saida !== '') {
                            return [$saida, 'jpg'];
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // usa o arquivo original abaixo
        }

        $original = file_get_contents($arquivo->getRealPath());

        return [is_string($original) ? $original : '', $extensaoOriginal];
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
