@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .filtro-section{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;padding:16px;background:#f9fbf8;border-radius:14px;margin-bottom:20px}
    .filtro-field{display:flex;flex-direction:column;gap:6px}
    .filtro-field label{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#5c6b61}
    .filtro-field input,.filtro-field select{padding:8px 12px;border:1px solid #dde5dc;border-radius:8px;font-size:14px}
    .filtro-actions{display:flex;gap:10px;align-items:flex-end;grid-column:1/-1}
    .filtro-actions button{padding:8px 16px;background:#2f6b32;color:#fff;border:none;border-radius:8px;cursor:pointer;font-weight:800}
    .filtro-actions button:hover{background:#27592a}
    .filtro-actions a{padding:8px 16px;background:#dde5dc;color:#1a221c;border:none;border-radius:8px;cursor:pointer;font-weight:800;text-decoration:none;display:inline-flex;align-items:center}
    .filtro-actions a:hover{background:#d3ddd2}
    .gerencial-grid{display:grid;gap:16px;margin-bottom:20px}
    .gerencial-card{background:linear-gradient(180deg,#fff 0%,#f8faf7 100%);border:1px solid #dde5dc;border-radius:16px;padding:16px}
    .gerencial-card h3{margin:0 0 12px;font-size:16px;color:#1a221c}
    .gerencial-list{display:grid;gap:8px}
    .gerencial-item{display:grid;grid-template-columns:1fr auto;gap:12px;align-items:center;padding:10px 12px;border:1px solid #e8eee8;border-radius:10px;font-size:13px}
    .gerencial-item strong{color:#1a221c}
    .gerencial-item small{color:#5c6b61}
    .table-alunos{width:100%;border-collapse:collapse}
    .table-alunos thead{background:#f9fbf8;border-top:1px solid #dde5dc;border-bottom:1px solid #dde5dc}
    .table-alunos th{padding:12px 14px;text-align:left;font-size:12px;font-weight:800;text-transform:uppercase;color:#5c6b61;letter-spacing:.06em}
    .table-alunos td{padding:14px;border-bottom:1px solid #eef2f3;font-size:13px}
    .table-alunos tbody tr:hover{background:#f9fbf8}
    .table-alunos .name{font-weight:800;color:#1a221c}
    .table-alunos .badge{display:inline-flex;align-items:center;padding:4px 8px;border-radius:999px;font-size:11px;font-weight:700}
    .table-alunos .late{background:#fff0f1;color:#c4474c}
    .table-alunos .ok{background:#edf7ef;color:#2f6b32}
    .table-alunos .warning{background:#fff7e8;color:#9b7a2f}
    .table-alunos .neutral{background:#eef2f3;color:#5c6b61}
    .links-rapidos{display:flex;gap:8px}
    .links-rapidos a{display:inline-flex;align-items:center;padding:6px 10px;background:#eef5ee;color:#27402b;text-decoration:none;border-radius:8px;font-size:11px;font-weight:800}
    .links-rapidos a:hover{background:#e3efe5}
    .empty-state{text-align:center;padding:40px 20px;color:#5c6b61}
    .empty-state h3{font-size:18px;margin-bottom:8px}
    @media (max-width: 980px){
        .filtro-section{grid-template-columns:1fr}
        .filtro-actions{grid-column:1/-1}
        .table-alunos{font-size:12px}
        .table-alunos th,.table-alunos td{padding:10px}
    }
</style>
@endsection

@section('content')
<div class="dashboard-shell">
    <section class="dashboard-hero" style="border-radius:12px;padding:18px">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Relatório</span>
                <h1>Alunos com Mensalidades Atrasadas</h1>
                <p>Visualize alunos em atraso com histórico de pagamentos, graduações e informações gerenciais.</p>
                <div class="dashboard-actions">
                    <a href="{{ route('dashboard') }}" class="secondary">Voltar ao painel</a>
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Total Atrasado</span>
                    <span class="hero-stat__value">{{ $totalAtrasados }}</span>
                    <span class="hero-stat__hint">Mensalidades vencidas</span>
                </div>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-header">
            <div class="section-title">
                <h2>Filtros Avançados</h2>
                <p>Refine a busca para encontrar alunos específicos</p>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('relatorio.alunos.atrasados') }}" class="filtro-section">
                <div class="filtro-field">
                    <label>Nome</label>
                    <input type="text" name="nome" value="{{ $filters['nome'] ?? '' }}" placeholder="Procure por nome...">
                </div>

                <div class="filtro-field">
                    <label>Faixa</label>
                    <select name="faixa">
                        <option value="">Todas</option>
                        <option value="branca" @selected(($filters['faixa'] ?? null) === 'branca')>Branca</option>
                        <option value="amarela" @selected(($filters['faixa'] ?? null) === 'amarela')>Amarela</option>
                        <option value="laranja" @selected(($filters['faixa'] ?? null) === 'laranja')>Laranja</option>
                        <option value="vermelha" @selected(($filters['faixa'] ?? null) === 'vermelha')>Vermelha</option>
                        <option value="marrom" @selected(($filters['faixa'] ?? null) === 'marrom')>Marrom</option>
                        <option value="preta" @selected(($filters['faixa'] ?? null) === 'preta')>Preta</option>
                    </select>
                </div>

                <div class="filtro-field">
                    <label>Tipo</label>
                    <select name="tipo">
                        <option value="">Todos</option>
                        <option value="kids" @selected(($filters['tipo'] ?? null) === 'kids')>Kids</option>
                        <option value="adultos" @selected(($filters['tipo'] ?? null) === 'adultos')>Adultos</option>
                    </select>
                </div>

                @if($isAdmin)
                <div class="filtro-field">
                    <label>Filial</label>
                    <select name="filial_id">
                        <option value="">Todas</option>
                        @foreach($filiais as $filial)
                            <option value="{{ $filial->id }}" @selected(($filters['filial_id'] ?? null) == $filial->id)>{{ $filial->nome }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="filtro-actions">
                    <button type="submit">🔍 Filtrar</button>
                    <a href="{{ route('relatorio.alunos.atrasados') }}">↻ Limpar</a>
                </div>
            </form>
        </div>
    </div>

    @if($alunos->count() > 0)
    <div class="card">
        <div class="card-header">
            <div class="section-title">
                <h2>Alunos em Atraso</h2>
                <span class="data-chip late">{{ $alunos->count() }} registros</span>
            </div>
        </div>
        <div class="card-body">
            <div style="overflow-x:auto">
                <table class="table-alunos">
                    <thead>
                    <tr>
                        <th>Aluno</th>
                        <th>Filial</th>
                        <th>Contato</th>
                        <th>Faixa/Grau</th>
                        <th>Valor Mens.</th>
                        <th>Próx. Vencimento</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alunos as $aluno)
                    <tr>
                        <td><span class="name">{{ $aluno['nome'] }}</span></td>
                        <td>{{ $aluno['filial'] ?: '-' }}</td>
                        <td>
                            <small>{{ $aluno['telefone'] }}<br>{{ $aluno['email'] }}</small>
                        </td>
                        <td>{{ $aluno['faixa'] }} / {{ $aluno['grau'] }}</td>
                        <td>R$ {{ number_format((float) $aluno['valor_mensalidade'], 2, ',', '.') }}</td>
                        <td>{{ optional($aluno['proximo_vencimento'])->format('d/m/Y') ?: '-' }}</td>
                        <td><span class="badge {{ $aluno['mensalidade_class'] }}">{{ $aluno['mensalidade_label'] }}</span></td>
                        <td>
                            <div class="links-rapidos">
                                <a href="{{ route('alunos.show', $aluno['id']) }}" target="_blank">Ver perfil</a>
                                <a href="{{ route('alunos.edit', $aluno['id']) }}" target="_blank">Editar</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="gerencial-grid">
        <div class="card">
            <div class="card-header">
                <h3>Últimos Pagamentos (3 Mais Recentes)</h3>
            </div>
            <div class="card-body">
                @if($alunos->count() > 0)
                    <div style="display:grid;gap:16px">
                    @foreach($alunos as $aluno)
                        <div>
                            <strong style="color:#1a221c;display:block;margin-bottom:8px">{{ $aluno['nome'] }}</strong>
                            <div class="gerencial-list">
                            @forelse($aluno['ultimosPagamentos'] as $pagamento)
                                <div class="gerencial-item">
                                    <div>
                                        <small>{{ optional($pagamento->referencia_mes)->format('m/Y') }} • Pago em {{ optional($pagamento->pago_em)->format('d/m/Y') ?: 'Pendente' }}</small>
                                    </div>
                                    <span style="font-weight:800;color:#2f6b32">R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}</span>
                                </div>
                            @empty
                                <div style="color:#999;font-size:12px">Sem pagamentos registrados</div>
                            @endforelse
                            </div>
                        </div>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Histórico de Graduações (3 Mais Recentes)</h3>
            </div>
            <div class="card-body">
                @if($alunos->count() > 0)
                    <div style="display:grid;gap:16px">
                    @foreach($alunos as $aluno)
                        <div>
                            <strong style="color:#1a221c;display:block;margin-bottom:8px">{{ $aluno['nome'] }}</strong>
                            <div class="gerencial-list">
                            @forelse($aluno['ultimasGraduacoes'] as $graduacao)
                                <div class="gerencial-item">
                                    <div>
                                        <small>{{ optional($graduacao->graduado_em)->format('d/m/Y') }} • {{ $graduacao->faixa_anterior }}/{{ $graduacao->grau_anterior }} → {{ $graduacao->faixa_nova }}/{{ $graduacao->grau_novo }}</small>
                                    </div>
                                    <small style="color:#5c6b61">por {{ $graduacao->usuario?->name ?: '-' }}</small>
                                </div>
                            @empty
                                <div style="color:#999;font-size:12px">Sem graduações registradas</div>
                            @endforelse
                            </div>
                        </div>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @else
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <h3>✓ Nenhum aluno em atraso</h3>
                <p style="color:#999">Todos os alunos estão com mensalidades em dia. Excelente trabalho!</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="margin-top:16px;display:inline-block">Voltar ao painel</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
