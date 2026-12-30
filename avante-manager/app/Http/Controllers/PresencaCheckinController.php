<?php

namespace App\Http\Controllers;

use App\Models\ListaPresenca;
use App\Models\Presenca;
use App\Support\PresencaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresencaCheckinController extends Controller
{
    public function __construct(private PresencaService $presencaService)
    {
    }

    /**
     * Página aberta após o aluno escanear o QR Code.
     */
    public function show(Request $request, string $token)
    {
        $lista = $this->buscarListaPorToken($token);
        if (!$lista) {
            return response()->view('presencas.qr-invalido', [
                'motivo' => 'QR Code inválido ou substituído por um novo.',
            ], 404);
        }

        $user = Auth::user();

        if (!$user->isAluno()) {
            $podeGerenciar = $user->isAdmin()
                || ($user->isProfessor() && $this->presencaService->podeGerenciarFilial($user, (int) $lista->filial_id));

            return view('presencas.checkin', [
                'lista' => $lista,
                'aluno' => null,
                'existente' => null,
                'cruzada' => false,
                'erro' => null,
                'staff' => true,
                'podeGerenciar' => $podeGerenciar,
            ]);
        }

        $aluno = $user->alunoVinculado();
        if (!$aluno) {
            return view('presencas.checkin', [
                'lista' => $lista,
                'aluno' => null,
                'existente' => null,
                'cruzada' => false,
                'erro' => 'Não encontramos um cadastro de aluno vinculado à sua conta. Procure o professor da sua unidade.',
                'staff' => false,
                'podeGerenciar' => false,
            ]);
        }

        $aluno->loadMissing(['filial', 'horarioTreino']);

        $existente = Presenca::query()
            ->where('lista_presenca_id', $lista->id)
            ->where('aluno_id', $aluno->id)
            ->first();

        $erro = null;
        if (!$existente) {
            $erro = $this->presencaService->motivoBloqueioCheckin($lista, $aluno)
                ?? session('presenca_erro');
        }

        $cruzada = (int) $aluno->filial_id !== (int) $lista->filial_id;

        return view('presencas.checkin', [
            'lista' => $lista,
            'aluno' => $aluno,
            'existente' => $existente,
            'cruzada' => $cruzada,
            'erro' => $erro,
            'staff' => false,
            'podeGerenciar' => false,
        ]);
    }

    /**
     * Confirma a presença após o clique do aluno no botão de confirmação.
     */
    public function confirmar(Request $request, string $token)
    {
        $lista = $this->buscarListaPorToken($token);
        if (!$lista) {
            return response()->view('presencas.qr-invalido', [
                'motivo' => 'QR Code inválido ou substituído por um novo.',
            ], 404);
        }

        $user = Auth::user();
        if (!$user->isAluno()) {
            return redirect()->route('presencas.qr', ['token' => $token]);
        }

        $aluno = $user->alunoVinculado();
        if (!$aluno) {
            return redirect()->route('presencas.qr', ['token' => $token]);
        }

        $resultado = $this->presencaService->registrarCheckin($lista, $aluno, $user);

        if (empty($resultado['ok'])) {
            return redirect()->route('presencas.qr', ['token' => $token])
                ->with('presenca_erro', $resultado['mensagem'] ?? 'Não foi possível confirmar a presença.');
        }

        return redirect()
            ->to(route('alunos.show', $aluno) . '#presencas')
            ->with('presenca_sucesso', $resultado['mensagem']);
    }

    private function buscarListaPorToken(string $token): ?ListaPresenca
    {
        return ListaPresenca::query()
            ->with(['filial', 'horarioTreino'])
            ->where('token', $token)
            ->first();
    }
}
