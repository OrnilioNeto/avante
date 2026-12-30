@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .dashboard-cards a.metric-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .dashboard-cards a.metric-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 48px rgba(196, 71, 76, 0.25);
    }
    .dashboard-cards a.metric-card:active {
        transform: translateY(-4px);
    }
    .dashboard-hero__meta a.hero-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.16);
    }
</style>
@endsection

@section('content')
<div class="dashboard-shell">
    <section class="dashboard-hero">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Painel de gestão</span>
                <h1>Visão central da operação da academia</h1>
                <p>Uma leitura rápida para acompanhar alunos, mensalidades, graduações e filiais sem precisar abrir várias telas. Use este painel para decidir o que precisa de atenção agora.</p>
                @if(auth()->user()?->isProfessor() && auth()->user()->unidadeNomes() !== '')
                    <div style="margin-top:12px">
                        <span class="data-chip" style="background:rgba(255,255,255,.14);color:#fff;border:1px solid rgba(255,255,255,.18)">Unidade: {{ auth()->user()->unidadeNomes() }}</span>
                    </div>
                @endif
                <div class="dashboard-actions">
                    <a href="{{ route('alunos.index') }}" class="primary">Abrir alunos</a>
                    <a href="{{ route('presencas.index') }}" class="secondary">Listas de presença</a>
                    <a href="{{ route('convites.index') }}" class="secondary">Gerenciar convites</a>
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('parametros.index') }}" class="secondary">Ver parâmetros</a>
                    @endif
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Alunos</span>
                    <span class="hero-stat__value">{{ $alunos_count }}</span>
                    <span class="hero-stat__hint">Base total disponível no painel</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat__label">Filiais</span>
                    <span class="hero-stat__value">{{ $filiais_count }}</span>
                    <span class="hero-stat__hint">Unidades visíveis para sua conta</span>
                </div>
                <a href="{{ route('relatorio.alunos.atrasados') }}" class="hero-stat" style="text-decoration:none;color:inherit;display:block;transition:transform .2s,box-shadow .2s;cursor:pointer">
                    <span class="hero-stat__label">Atenção</span>
                    <span class="hero-stat__value">{{ $pagamentos_atrasados + $pagamentos_vencendo_hoje }}</span>
                    <span class="hero-stat__hint">Mensalidades que pedem ação imediata</span>
                </a>
            </div>
        </div>
    </section>

    <section class="dashboard-cards">
        <div class="metric-card green">
            <span class="metric-card__label">Mensalidades em dia</span>
            <div class="metric-card__value">{{ $pagamentos_em_dia }}</div>
            <div class="metric-card__sub">Alunos com situação regular no mês corrente.</div>
        </div>
        <a href="{{ route('relatorio.alunos.atrasados') }}" class="metric-card red">
            <span class="metric-card__label">Mensalidades atrasadas</span>
            <div class="metric-card__value">{{ $pagamentos_atrasados }}</div>
            <div class="metric-card__sub">Itens que precisam de cobrança ou revisão.</div>
        </a>
        <div class="metric-card orange">
            <span class="metric-card__label">Vencem hoje</span>
            <div class="metric-card__value">{{ $pagamentos_vencendo_hoje }}</div>
            <div class="metric-card__sub">Fila crítica para contato ainda hoje.</div>
        </div>
        <div class="metric-card">
            <span class="metric-card__label">Próximas graduações</span>
            <div class="metric-card__value">{{ $proximas_graduacoes }}</div>
            <div class="metric-card__sub">Estimativa para os próximos 45 dias.</div>
        </div>
    </section>

    <section class="dashboard-grid">
        <div class="panel-stack">
            <div class="card">
                <div class="card-header">
                    <div class="section-title">
                        <div>
                            <h2>Alunos em foco</h2>
                            <p>Lista priorizada para abrir rapidamente os perfis mais relevantes.</p>
                        </div>
                        <span class="data-chip">{{ $alunos_painel->count() }} registros</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="focus-list">
                        @forelse($alunos_painel->take(8) as $item)
                            <div class="focus-item">
                                <div>
                                    <strong>{{ $item['nome'] }}</strong>
                                    <small>{{ $item['filial'] ?: 'Sem filial' }} • {{ \App\Support\GraduacaoFaixas::nome($item['faixa']) }} / {{ $item['grau'] }} • Última graduação: {{ optional($item['data_ultima_graduacao'])->format('d/m/Y') ?: 'sem registro' }}</small>
                                </div>
                                <div class="focus-item__meta">
                                    <span class="data-chip {{ $item['mensalidade_class'] }}">{{ $item['mensalidade_label'] }}</span>
                                    <span style="font-size:13px;color:var(--muted)">Próximo vencimento: {{ optional($item['proximo_vencimento'])->format('d/m/Y') ?: '-' }}</span>
                                    <a href="{{ route('alunos.show', $item['id']) }}" class="focus-item__link">Abrir aluno</a>
                                </div>
                            </div>
                        @empty
                            <div class="alert">Nenhum aluno encontrado.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="section-title">
                        <div>
                            <h2>Visão operacional completa</h2>
                            <p>Acompanhe mensalidade, faixa, graduação e projeção em uma tabela única.</p>
                        </div>
                        <span class="data-chip neutral">Atualizado agora</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Aluno</th>
                                <th>Filial</th>
                                <th>Mensalidade</th>
                                <th>Faixa/Grau</th>
                                <th>Última graduação</th>
                                <th>Próxima projeção</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($alunos_painel as $item)
                                <tr>
                                    <td><strong>{{ $item['nome'] }}</strong></td>
                                    <td>{{ $item['filial'] ?: '-' }}</td>
                                    <td><span class="data-chip {{ $item['mensalidade_class'] }}">{{ $item['mensalidade_label'] }}</span></td>
                                    <td>{{ \App\Support\GraduacaoFaixas::nome($item['faixa']) }} / {{ $item['grau'] }}</td>
                                    <td>{{ optional($item['data_ultima_graduacao'])->format('d/m/Y') ?: '-' }}</td>
                                    <td>{{ optional($item['proxima_graduacao'])->format('d/m/Y') ?: '-' }}</td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('alunos.show', $item['id']) }}" class="btn btn-secondary btn-sm">Ver</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">Nenhum aluno encontrado.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <aside class="panel-stack">
            <div class="card h-100">
                <div class="card-header">
                    <div class="section-title">
                        <div>
                            <h2>Próximas prioridades</h2>
                            <p>Resumo prático para decidir a próxima ação.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="summary-grid mb-4">
                        <div class="summary-card">
                            <span class="summary-card__label">Em dia</span>
                            <div class="summary-card__value">{{ $pagamentos_em_dia }}</div>
                            <div class="summary-card__sub">Base regular no mês atual.</div>
                        </div>
                        <div class="summary-card">
                            <span class="summary-card__label">Crítico</span>
                            <div class="summary-card__value">{{ $pagamentos_atrasados + $pagamentos_vencendo_hoje }}</div>
                            <div class="summary-card__sub">Ação de cobrança imediata.</div>
                        </div>
                    </div>

                    <div class="mini-list">
                        <div class="mini-row">
                            <div>
                                <strong>Alunos cadastrados</strong>
                                <span>Total disponível para gestão</span>
                            </div>
                            <span class="data-chip neutral">{{ $alunos_count }}</span>
                        </div>
                        <div class="mini-row">
                            <div>
                                <strong>Graduações próximas</strong>
                                <span>Janela de 45 dias</span>
                            </div>
                            <span class="data-chip warning">{{ $proximas_graduacoes }}</span>
                        </div>
                        <div class="mini-row">
                            <div>
                                <strong>Filiais visíveis</strong>
                                <span>Escopo da sua conta</span>
                            </div>
                            <span class="data-chip neutral">{{ $filiais_count }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="section-title">
                        <div>
                            <h2>Ações rápidas</h2>
                            <p>Atalhos diretos para o fluxo mais usado.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dashboard-actions" style="margin-top:0">
                        <a href="{{ route('alunos.index') }}" class="primary" style="width:100%">Ir para alunos</a>
                        <a href="{{ route('presencas.index') }}" class="secondary" style="width:100%;color:#1a221c;border-color:#dde5dc;background:#fff">Listas de presença</a>
                        <a href="{{ route('convites.index') }}" class="secondary" style="width:100%;color:#1a221c;border-color:#dde5dc;background:#fff">Abrir convites</a>
                        @if(auth()->user()?->isAdmin())
                            <a href="{{ route('filials.index') }}" class="secondary" style="width:100%;color:#1a221c;border-color:#dde5dc;background:#fff">Gerenciar filiais</a>
                        @endif
                    </div>
                </div>
            </div>
        </aside>
    </section>
</div>
@endsection
