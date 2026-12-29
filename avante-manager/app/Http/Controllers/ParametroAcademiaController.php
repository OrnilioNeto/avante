<?php

namespace App\Http\Controllers;

use App\Models\AcademiaParametro;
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

        return view('parametros-academia.index', compact('modalidades', 'horarios', 'graduacaoParametros', 'academiaParametros'));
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

    public function destroyAcademiaParametro(AcademiaParametro $parametro): RedirectResponse
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $parametro->delete();

        return redirect()->route('parametros.index')->with('success', 'Parâmetro personalizado excluído com sucesso.');
    }
}
