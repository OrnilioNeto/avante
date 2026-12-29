<?php

namespace App\Http\Controllers;

use App\Models\AcademiaParametro;
use App\Models\GrauEspecialCriterio;
use App\Models\Modalidade;
use App\Models\HorarioTreino;
use App\Models\GraduacaoParametro;
use App\Support\GraduacaoFaixas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ParametroAcademiaController extends Controller
{
    public function index()
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Apenas administradores podem gerenciar parâmetros.');
        }

        $modalidades = Modalidade::orderBy('nome')->get();
        $horarios = HorarioTreino::orderBy('descricao')->get();
        $graduacaoParametros = GraduacaoParametro::orderBy('faixa')->orderBy('grau')->get();
        $academiaParametros = AcademiaParametro::orderBy('secao')->orderBy('ordem')->orderBy('titulo')->get();
        $criteriosEspeciais = GrauEspecialCriterio::orderBy('ordem')->orderBy('nome')->get();

        return view('parametros-academia.index', compact('modalidades', 'horarios', 'graduacaoParametros', 'academiaParametros', 'criteriosEspeciais'));
    }

    public function storeModalidade(Request $request): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'nome' => 'required|string|max:100|unique:modalidades,nome',
        ]);

        Modalidade::create([
            'nome' => $data['nome'],
            'ativo' => true,
        ]);

        return redirect()->route('parametros.index');
    }

    public function storeHorario(Request $request): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'descricao' => 'required|string|max:100|unique:horario_treinos,descricao',
        ]);

        HorarioTreino::create([
            'descricao' => $data['descricao'],
            'ativo' => true,
        ]);

        return redirect()->route('parametros.index');
    }

    public function storeGraduacaoParametro(Request $request): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $request->merge([
            'faixa' => GraduacaoFaixas::normalizar($request->input('faixa')) ?? $request->input('faixa'),
        ]);

        $data = $request->validate([
            'faixa' => ['required', 'string', 'max:50', Rule::in(GraduacaoFaixas::valores())],
            'grau' => 'required|integer|min:0|max:20',
            'meses_para_proxima_graduacao' => 'required|integer|min:1|max:60',
        ]);

        $faixa = GraduacaoFaixas::normalizar($data['faixa']) ?? strtolower(trim($data['faixa']));

        GraduacaoParametro::updateOrCreate(
            ['faixa' => $faixa, 'grau' => $data['grau']],
            ['meses_para_proxima_graduacao' => $data['meses_para_proxima_graduacao'], 'ativo' => true]
        );

        return redirect()->route('parametros.index');
    }

    public function storeAcademiaParametro(Request $request): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'secao' => 'required|string|max:100',
            'titulo' => 'required|string|max:150',
            'tipo' => 'required|string|max:50',
            'idade_min' => 'nullable|integer|min:0|max:99',
            'idade_max' => 'nullable|integer|min:0|max:99',
            'conteudo' => 'nullable|string',
            'ordem' => 'nullable|integer|min:0|max:999',
        ]);

        AcademiaParametro::create([
            'secao' => trim($data['secao']),
            'titulo' => trim($data['titulo']),
            'tipo' => $data['tipo'],
            'idade_min' => $data['idade_min'] ?? null,
            'idade_max' => $data['idade_max'] ?? null,
            'conteudo' => $data['conteudo'] ?? null,
            'ordem' => $data['ordem'] ?? 0,
            'ativo' => true,
        ]);

        return redirect()->route('parametros.index');
    }

    public function destroyModalidade(Modalidade $modalidade): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $modalidade->delete();

        return redirect()->route('parametros.index')->with('success', 'Modalidade excluída com sucesso.');
    }

    public function destroyHorario(HorarioTreino $horario): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $horario->delete();

        return redirect()->route('parametros.index')->with('success', 'Horário de treino excluído com sucesso.');
    }

    public function destroyGraduacaoParametro(GraduacaoParametro $parametro): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $parametro->delete();

        return redirect()->route('parametros.index')->with('success', 'Parâmetro de graduação excluído com sucesso.');
    }

    public function storeGrauEspecial(Request $request): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'nome' => 'required|string|max:100|unique:grau_especial_criterios,nome',
            'cor' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'ordem' => 'nullable|integer|min:0|max:999',
            'ativo' => 'nullable|boolean',
        ], [
            'nome.required' => 'Informe o nome do grau de comportamento.',
            'nome.unique' => 'Já existe um grau de comportamento com este nome.',
            'cor.required' => 'Selecione uma cor.',
            'cor.regex' => 'Selecione uma cor válida.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
        ]);

        GrauEspecialCriterio::create([
            'nome' => trim($data['nome']),
            'cor' => strtolower($data['cor']),
            'ordem' => $data['ordem'] ?? 0,
            'ativo' => $request->boolean('ativo', true),
        ]);

        return redirect()->route('parametros.index')->with('success', 'Grau de comportamento cadastrado com sucesso.');
    }

    public function updateGrauEspecial(Request $request, GrauEspecialCriterio $criterio): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'nome' => 'required|string|max:100|unique:grau_especial_criterios,nome,' . $criterio->id,
            'cor' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'ordem' => 'nullable|integer|min:0|max:999',
            'ativo' => 'nullable|boolean',
        ], [
            'nome.required' => 'Informe o nome do grau de comportamento.',
            'nome.unique' => 'Já existe um grau de comportamento com este nome.',
            'cor.required' => 'Selecione uma cor.',
            'cor.regex' => 'Selecione uma cor válida.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
        ]);

        $criterio->update([
            'nome' => trim($data['nome']),
            'cor' => strtolower($data['cor']),
            'ordem' => $data['ordem'] ?? 0,
            'ativo' => $request->boolean('ativo'),
        ]);

        return redirect()->route('parametros.index')->with('success', 'Grau de comportamento atualizado com sucesso.');
    }

    public function destroyGrauEspecial(GrauEspecialCriterio $criterio): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $nome = $criterio->nome;
        $criterio->delete();

        return redirect()->route('parametros.index')->with('success', 'Grau de comportamento "' . $nome . '" excluído. O histórico já concedido aos alunos foi preservado.');
    }

    public function destroyAcademiaParametro(AcademiaParametro $parametro): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $parametro->delete();

        return redirect()->route('parametros.index')->with('success', 'Parâmetro personalizado excluído com sucesso.');
    }
}
