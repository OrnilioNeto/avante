@extends('layouts.app')

@section('page_styles')
<style>
    .params-page{display:flex;flex-direction:column;gap:22px}
    .params-hero{position:relative;overflow:hidden;border-radius:26px;padding:28px;background:linear-gradient(135deg,#0f1511 0%,#223026 45%,#7e1d3d 100%);color:#fff;box-shadow:0 18px 50px rgba(15,21,17,.22)}
    .params-hero::after{content:'';position:absolute;inset:auto -80px -90px auto;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.20) 0%,rgba(255,255,255,0) 68%)}
    .params-hero__eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border-radius:999px;background:rgba(255,255,255,.12);font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
    .params-hero h1{margin:14px 0 10px;font-size:clamp(28px,3.6vw,40px);line-height:1.05;color:#fff}
    .params-hero p{max-width:880px;color:rgba(255,255,255,.84);font-size:15px;line-height:1.6}
    .params-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:20px}
    .span-6{grid-column:span 6}
    .span-12{grid-column:1/-1}
    .panel{background:#fff;border:1px solid #dde5dc;border-radius:22px;box-shadow:0 14px 36px rgba(15,21,17,.06);overflow:hidden;min-width:0}
    .params-grid > *{min-width:0}
    .panel__head{padding:18px 20px;border-bottom:1px solid #e5ede5;background:linear-gradient(180deg,#ffffff 0%,#f8faf7 100%)}
    .panel__head h2,.panel__head h3{margin:0;font-size:18px}
    .panel__body{padding:20px}
    .hint{display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border-radius:16px;background:#eef5ee;border:1px solid #d9e6d8;color:#27402b;line-height:1.55}
    .hint strong{display:block;margin-bottom:4px}
    .chip-row{display:flex;flex-wrap:wrap;gap:10px}
    .chip{display:inline-flex;align-items:center;gap:8px;padding:9px 12px;border-radius:999px;background:#f3f8f3;border:1px solid #d9e6d8;color:#2a3950;font-size:13px;font-weight:600}
    .chip-remove{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;min-height:0;padding:0;border-radius:50%;background:#fdecee;color:#b33945;border:1px solid #f1c7cc;font-size:15px;font-weight:800;line-height:1;box-shadow:none;cursor:pointer}
    .chip-remove:hover{background:#fbd5da;transform:none;box-shadow:none}
    .soft-table .btn-danger-soft{padding:6px 12px;font-size:12px;border-radius:10px}
    .form-stack{display:grid;gap:14px}
    .form-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:14px}
    .field-2{grid-column:span 2}
    .field-3{grid-column:span 3}
    .field-4{grid-column:span 4}
    .field-6{grid-column:span 6}
    .field-8{grid-column:span 8}
    .field-12{grid-column:1/-1}
    .color-input{padding:3px !important;height:44px;cursor:pointer}
    .field-label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:#32415b}
    .field-help{margin-top:6px;color:#6a778d;font-size:12px;line-height:1.45}
    .form-grid .btn{white-space:normal;line-height:1.2;text-align:center}
    .soft-table{width:100%;border-collapse:separate;border-spacing:0 10px;box-shadow:none;background:transparent}
    .soft-table thead th{background:transparent;border:none;color:#58657d;font-size:12px;text-transform:uppercase;letter-spacing:.06em;padding:0 14px 4px}
    .soft-table tbody tr{background:#fff;box-shadow:0 8px 20px rgba(15,23,42,.05)}
    .soft-table tbody td{border-top:1px solid #edf2f8;border-bottom:1px solid #edf2f8}
    .soft-table tbody td:first-child{border-left:1px solid #edf2f8;border-top-left-radius:16px;border-bottom-left-radius:16px}
    .soft-table tbody td:last-child{border-right:1px solid #edf2f8;border-top-right-radius:16px;border-bottom-right-radius:16px}
    .section-card{border:1px solid #dde5dc;border-radius:18px;background:linear-gradient(180deg,#ffffff 0%,#f9fbf9 100%);overflow:hidden}
    .section-card__head{display:flex;justify-content:space-between;gap:16px;align-items:center;padding:16px 18px;border-bottom:1px solid #e5ede5}
    .section-card__title{display:flex;align-items:center;gap:10px;font-weight:800;color:#1f2d45}
    .section-card__meta{color:#6a778d;font-size:13px}
    .section-card__body{padding:0 0 4px}
    .pill{display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#edf4ed;color:#27402b;font-size:12px;font-weight:700}
    .actions-right{display:flex;justify-content:flex-end}
    .btn-danger-soft{background:#fff;border:1px solid #f1c7cc;color:#b33945;box-shadow:none}
    .btn-danger-soft:hover{background:#fff0f2;transform:translateY(-1px)}
    @media (max-width: 980px){
        .span-6,.field-2,.field-3,.field-4,.field-6,.field-8{grid-column:1/-1}
        .params-hero{padding:22px 18px;border-radius:20px}
        .params-hero h1{font-size:30px}
        .panel__head,.panel__body{padding:16px}
        .section-card__head{padding:14px;flex-wrap:wrap}
        .params-page{gap:16px}
    }
    @media (max-width: 640px){
        .params-hero{padding:18px 16px;border-radius:18px}
        .params-hero h1{font-size:26px}
        .params-hero p{font-size:14px}
        .panel{border-radius:16px}
        .panel__body{padding:14px}
        .soft-table{min-width:560px}
        .soft-table tbody td{padding:10px 12px}
        .form-grid{gap:10px}
    }
</style>
@endsection

@section('content')
<div class="params-page">
    <section class="params-hero">
        <span class="params-hero__eyebrow">Configuração da academia</span>
        <h1>Parâmetros da Academia</h1>
        <p>Organize modalidades, horários, regras de graduação e blocos personalizados em uma tela mais limpa. O objetivo aqui é deixar cada tipo de parâmetro visível de forma direta, sem misturar funções diferentes no mesmo bloco.</p>
    </section>

    @if(session('success'))
        <div class="alert" style="background:#f0fdf4;border-color:#86efac;color:#166534">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert" style="background:#fff0f1;border-color:#f1c7cc;color:#8e2733">
            <strong>Corrija os erros:</strong>
            <ul style="margin:6px 0 0 18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="params-grid">
        <div class="panel span-6">
            <div class="panel__head">
                <h2>Modalidades</h2>
            </div>
            <div class="panel__body form-stack">
                <div class="hint">
                    <div>
                        <strong>O que entra aqui</strong>
                        Cadastre estilos, turmas ou modalidades que serão usadas nos alunos e nos filtros do sistema.
                    </div>
                </div>

                <form method="POST" action="{{ route('parametros.modalidades.store') }}" class="form-grid">
                    @csrf
                    <div class="field-6">
                        <label class="field-label">Nome da modalidade</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex: Jiu-Jitsu Adulto" required>
                    </div>
                    <div class="field-6" style="display:flex;align-items:end;">
                        <button type="submit" class="btn btn-primary" style="width:100%">Adicionar modalidade</button>
                    </div>
                </form>

                <div class="chip-row">
                    @forelse($modalidades as $modalidade)
                        <span class="chip">
                            {{ $modalidade->nome }}
                            <form method="POST" action="{{ route('parametros.modalidades.destroy', $modalidade) }}" style="display:inline;margin:0" onsubmit="return confirm('Excluir esta modalidade?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="chip-remove" title="Excluir modalidade" aria-label="Excluir modalidade {{ $modalidade->nome }}">&times;</button>
                            </form>
                        </span>
                    @empty
                        <span class="text-muted">Nenhuma modalidade cadastrada</span>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="panel span-6">
            <div class="panel__head">
                <h2>Horários de treino</h2>
            </div>
            <div class="panel__body form-stack">
                <div class="hint">
                    <div>
                        <strong>O que entra aqui</strong>
                        Use horários fixos ou janelas de treino para associar ao cadastro do aluno.
                    </div>
                </div>

                <form method="POST" action="{{ route('parametros.horarios.store') }}" class="form-grid">
                    @csrf
                    <div class="field-6">
                        <label class="field-label">Descrição do horário</label>
                        <input type="text" name="descricao" class="form-control" placeholder="Ex: Seg/Qua/Sex 19:00" required>
                    </div>
                    <div class="field-6" style="display:flex;align-items:end;">
                        <button type="submit" class="btn btn-primary" style="width:100%">Adicionar horário</button>
                    </div>
                </form>

                <div class="chip-row">
                    @forelse($horarios as $horario)
                        <span class="chip">
                            {{ $horario->descricao }}
                            <form method="POST" action="{{ route('parametros.horarios.destroy', $horario) }}" style="display:inline;margin:0" onsubmit="return confirm('Excluir este horário?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="chip-remove" title="Excluir horário" aria-label="Excluir horário {{ $horario->descricao }}">&times;</button>
                            </form>
                        </span>
                    @empty
                        <span class="text-muted">Nenhum horário cadastrado</span>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="panel span-12">
            <div class="panel__head">
                <h2>Parâmetros de graduação</h2>
                <span class="pill">Faixa + grau</span>
            </div>
            <div class="panel__body form-stack">
                <div class="hint">
                    <div>
                        <strong>Regra principal</strong>
                        Defina em quantos meses o aluno pode avançar na graduação para cada combinação de faixa e grau.
                    </div>
                </div>

                <form method="POST" action="{{ route('parametros.graduacao.store') }}" class="form-grid">
                    @csrf
                    <div class="field-4">
                        <label class="field-label">Faixa</label>
                        <select name="faixa" class="form-select" required>
                            @include('partials.faixa-options', ['selected' => old('faixa')])
                        </select>
                    </div>
                    <div class="field-2">
                        <label class="field-label">Grau</label>
                        <input type="number" name="grau" min="0" max="20" class="form-control" required>
                    </div>
                    <div class="field-4">
                        <label class="field-label">Meses para próxima graduação</label>
                        <input type="number" name="meses_para_proxima_graduacao" min="1" max="60" class="form-control" required>
                    </div>
                    <div class="field-2" style="display:flex;align-items:end;">
                        <button type="submit" class="btn btn-primary">Salvar regra</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="soft-table">
                        <thead>
                        <tr>
                            <th>Faixa</th>
                            <th>Grau</th>
                            <th>Meses</th>
                            <th>Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($graduacaoParametros as $p)
                            <tr>
                                <td>{{ \App\Support\GraduacaoFaixas::nome($p->faixa) }}</td>
                                <td>{{ $p->grau }}</td>
                                <td>{{ $p->meses_para_proxima_graduacao }}</td>
                                <td>
                                    <form method="POST" action="{{ route('parametros.graduacao.destroy', $p) }}" onsubmit="return confirm('Excluir este parâmetro de graduação?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-soft">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Nenhum parâmetro de graduação cadastrado.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="panel span-12" id="graus-comportamento">
            <div class="panel__head">
                <h2>Graus de comportamento (Kids / Juvenil)</h2>
                <span class="pill">Personalizável</span>
            </div>
            <div class="panel__body form-stack">
                <div class="hint">
                    <div>
                        <strong>Como funciona</strong>
                        Cadastre os critérios e escolha uma cor para cada grau. Na página do aluno, o professor registra os graus conquistados e as cores aparecem na ponta esquerda da faixa (lado oposto à ponteira preta). Excluir um critério não apaga o histórico já concedido aos alunos.
                    </div>
                </div>

                <form method="POST" action="{{ route('parametros.graus-especiais.store') }}" class="form-grid">
                    @csrf
                    <div class="field-4">
                        <label class="field-label">Nome do critério</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex.: Comportamento e Disciplina" required maxlength="100">
                    </div>
                    <div class="field-2">
                        <label class="field-label">Cor</label>
                        <input type="color" name="cor" class="form-control color-input" value="#f1c232" required>
                    </div>
                    <div class="field-2">
                        <label class="field-label">Ordem</label>
                        <input type="number" name="ordem" class="form-control" min="0" max="999" value="{{ ($criteriosEspeciais->max('ordem') ?? 0) + 1 }}">
                    </div>
                    <div class="field-2">
                        <label class="field-label">Status</label>
                        <select name="ativo" class="form-select">
                            <option value="1">Ativo</option>
                            <option value="0">Inativo</option>
                        </select>
                    </div>
                    <div class="field-2" style="display:flex;align-items:end;">
                        <button type="submit" class="btn btn-primary" style="width:100%">Adicionar</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="soft-table">
                        <thead>
                        <tr>
                            <th>Ordem</th>
                            <th>Cor</th>
                            <th>Critério</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($criteriosEspeciais as $criterioEspecial)
                            <tr>
                                <td>{{ $criterioEspecial->ordem }}</td>
                                <td>
                                    <span style="display:inline-block;width:22px;height:22px;border-radius:50%;background:{{ $criterioEspecial->cor }};border:2px solid #fff;box-shadow:0 0 0 1px #d7e1d6;vertical-align:middle"></span>
                                    <span style="font-size:12px;color:#58657d;margin-left:6px">{{ $criterioEspecial->cor }}</span>
                                </td>
                                <td><strong>{{ $criterioEspecial->nome }}</strong></td>
                                <td><span class="badge {{ $criterioEspecial->ativo ? 'badge-success' : 'badge-neutral' }}">{{ $criterioEspecial->ativo ? 'Ativo' : 'Inativo' }}</span></td>
                                <td>
                                    <div class="table-actions">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="toggleGrauEspecialEdit({{ $criterioEspecial->id }})">Editar</button>
                                        <form method="POST" action="{{ route('parametros.graus-especiais.destroy', $criterioEspecial) }}" onsubmit="return confirm('Excluir o critério {{ $criterioEspecial->nome }}? O histórico dos alunos será preservado.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-soft btn-sm">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr id="edit-grau-{{ $criterioEspecial->id }}" style="display:none">
                                <td colspan="5" style="padding:14px">
                                    <form method="POST" action="{{ route('parametros.graus-especiais.update', $criterioEspecial) }}" class="form-grid">
                                        @csrf
                                        @method('PUT')
                                        <div class="field-4">
                                            <label class="field-label">Nome do critério</label>
                                            <input type="text" name="nome" class="form-control" value="{{ $criterioEspecial->nome }}" required maxlength="100">
                                        </div>
                                        <div class="field-2">
                                            <label class="field-label">Cor</label>
                                            <input type="color" name="cor" class="form-control color-input" value="{{ $criterioEspecial->cor }}" required>
                                        </div>
                                        <div class="field-2">
                                            <label class="field-label">Ordem</label>
                                            <input type="number" name="ordem" class="form-control" min="0" max="999" value="{{ $criterioEspecial->ordem }}">
                                        </div>
                                        <div class="field-2">
                                            <label class="field-label">Status</label>
                                            <select name="ativo" class="form-select">
                                                <option value="1" @selected($criterioEspecial->ativo)>Ativo</option>
                                                <option value="0" @selected(!$criterioEspecial->ativo)>Inativo</option>
                                            </select>
                                        </div>
                                        <div class="field-2" style="display:flex;align-items:end;gap:8px;">
                                            <button type="submit" class="btn btn-primary" style="width:100%">Salvar</button>
                                        </div>
                                        <div class="field-12" style="display:flex;justify-content:flex-end">
                                            <button type="button" class="btn btn-secondary btn-sm" onclick="toggleGrauEspecialEdit({{ $criterioEspecial->id }})">Cancelar</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Nenhum grau de comportamento cadastrado.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="panel span-12">
            <div class="panel__head">
                <h2>Parâmetros personalizados</h2>
                <span class="pill">Ex.: Kids, Adultos, Competição</span>
            </div>
            <div class="panel__body form-stack">
                <div class="hint">
                    <div>
                        <strong>Como organizar</strong>
                        A <strong>seção</strong> agrupa tudo que pertence ao mesmo bloco. Exemplo: a seção <strong>Kids</strong> pode ter itens como faixa etária, sequência de faixas e observações.
                    </div>
                </div>

                <form method="POST" action="{{ route('parametros.generico.store') }}" class="form-stack">
                    @csrf
                    <div class="form-grid">
                        <div class="field-3">
                            <label class="field-label">Seção</label>
                            <input type="text" name="secao" class="form-control" placeholder="Ex: Kids" required>
                        </div>
                        <div class="field-3">
                            <label class="field-label">Título do item</label>
                            <input type="text" name="titulo" class="form-control" placeholder="Ex: Faixa Etária" required>
                        </div>
                        <div class="field-2">
                            <label class="field-label">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="texto">Texto</option>
                                <option value="sequencia">Sequência</option>
                                <option value="faixa_etaria">Faixa etária</option>
                                <option value="lista">Lista</option>
                            </select>
                        </div>
                        <div class="field-2">
                            <label class="field-label">Idade mín.</label>
                            <input type="number" name="idade_min" class="form-control" min="0" max="99" placeholder="Opcional">
                        </div>
                        <div class="field-2">
                            <label class="field-label">Idade máx.</label>
                            <input type="number" name="idade_max" class="form-control" min="0" max="99" placeholder="Opcional">
                        </div>
                        <div class="field-2">
                            <label class="field-label">Ordem</label>
                            <input type="number" name="ordem" class="form-control" min="0" max="999" value="0">
                        </div>
                        <div class="field-12">
                            <label class="field-label">Conteúdo</label>
                            <textarea name="conteudo" class="form-control" rows="3" placeholder="Ex: 4 a 6 anos, 7 a 9 anos ou uma sequência de faixas"></textarea>
                            <div class="field-help">Use este campo para texto livre, listas ou sequências específicas do bloco.</div>
                        </div>
                    </div>
                    <div class="actions-right">
                        <button type="submit" class="btn btn-primary">Adicionar parâmetro personalizado</button>
                    </div>
                </form>

                @php
                    $parametrosPorSecao = $academiaParametros->groupBy('secao');
                @endphp

                @forelse($parametrosPorSecao as $secao => $itens)
                    <div class="section-card">
                        <div class="section-card__head">
                            <div class="section-card__title">
                                <span class="pill">{{ $secao }}</span>
                                <span>{{ $itens->count() }} item(ns)</span>
                            </div>
                            <div class="section-card__meta">Itens ordenados por posição e título</div>
                        </div>
                        <div class="section-card__body table-responsive">
                            <table class="soft-table mb-0">
                                <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Tipo</th>
                                    <th>Idade</th>
                                    <th>Ordem</th>
                                    <th>Conteúdo</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($itens as $ap)
                                    <tr>
                                        <td>{{ $ap->titulo }}</td>
                                        <td>{{ $ap->tipo }}</td>
                                        <td>{{ $ap->idade_min ?? '-' }} - {{ $ap->idade_max ?? '-' }}</td>
                                        <td>{{ $ap->ordem }}</td>
                                        <td>{{ $ap->conteudo ?: '-' }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('parametros.generico.destroy', $ap) }}" onsubmit="return confirm('Confirma exclusão deste parâmetro?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger-soft">Excluir</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="hint">
                        <div>
                            <strong>Nenhum parâmetro personalizado cadastrado</strong>
                            Adicione a primeira seção usando o formulário acima para começar a montar blocos como Kids ou Adultos.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
<script>
function toggleGrauEspecialEdit(id) {
    var row = document.getElementById('edit-grau-' + id);
    if (!row) return;
    row.style.display = (row.style.display === 'none' || !row.style.display) ? 'table-row' : 'none';
}
</script>
@endsection
