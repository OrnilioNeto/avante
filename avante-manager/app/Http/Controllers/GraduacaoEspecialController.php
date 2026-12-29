<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\AlunoGrauEspecial;
use App\Models\GrauEspecialCriterio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GraduacaoEspecialController extends Controller
{
    public function store(Request $request, Aluno $aluno)
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        if ($user->isProfessor() && (int) $user->filial_id !== (int) $aluno->filial_id) {
            abort(403);
        }

        if (!$aluno->elegivelGraduacaoEspecial()) {
            return back()->withInput()->withErrors([
                'criterio_id' => 'Os graus de comportamento são destinados a alunos kids/juvenil.',
            ]);
        }

        $data = $request->validate([
            'criterio_id' => [
                'required',
                'integer',
                Rule::exists('grau_especial_criterios', 'id')->where('ativo', true),
            ],
            'concedido_em' => 'required|date',
            'observacao' => 'nullable|string|max:500',
        ], [
            'criterio_id.required' => 'Selecione o grau de comportamento.',
            'criterio_id.integer' => 'Selecione um grau de comportamento válido.',
            'criterio_id.exists' => 'Selecione um grau de comportamento ativo e válido.',
            'concedido_em.required' => 'Informe a data da conquista.',
            'concedido_em.date' => 'Informe uma data válida.',
            'observacao.max' => 'A observação pode ter no máximo 500 caracteres.',
        ]);

        $criterio = GrauEspecialCriterio::findOrFail($data['criterio_id']);

        $existe = AlunoGrauEspecial::where('aluno_id', $aluno->id)
            ->where('criterio_id', $criterio->id)
            ->exists();

        if ($existe) {
            return back()->withInput()->withErrors([
                'criterio_id' => 'Este grau de comportamento já foi concedido a este aluno.',
            ]);
        }

        AlunoGrauEspecial::create([
            'aluno_id' => $aluno->id,
            'criterio_id' => $criterio->id,
            'nome_criterio' => $criterio->nome,
            'cor' => $criterio->cor,
            'concedido_em' => $data['concedido_em'],
            'registrado_por_user_id' => $user->id,
            'observacao' => $data['observacao'] ?? null,
        ]);

        return back()->with('success', 'Grau de comportamento "' . $criterio->nome . '" registrado com sucesso.');
    }

    public function destroy(Aluno $aluno, AlunoGrauEspecial $registro)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Apenas administradores podem remover registros de grau de comportamento.');
        }

        if ((int) $registro->aluno_id !== (int) $aluno->id) {
            abort(404);
        }

        $nome = $registro->nome_criterio;
        $registro->delete();

        return back()->with('success', 'Registro de grau de comportamento "' . $nome . '" removido com sucesso.');
    }
}
