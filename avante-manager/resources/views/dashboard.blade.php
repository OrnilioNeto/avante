@extends('layouts.app')

@section('page_styles')
<style>
    .dashboard-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
    .metric-card{background:linear-gradient(135deg,#ffffff 0%,#f8faf7 100%);border:1px solid #dde5dc;border-radius:18px;padding:18px;box-shadow:0 8px 20px rgba(15,21,17,.06)}
    .metric-card__label{font-size:12px;font-weight:700;color:#5c6b61;text-transform:uppercase;letter-spacing:.05em}
    .metric-card__value{font-size:36px;font-weight:900;margin:10px 0 0;color:#1a221c}
    .metric-card__sub{font-size:13px;color:#5c6b61;margin-top:6px}
    .metric-card.green .metric-card__value{color:#2f6b32}
    .metric-card.red .metric-card__value{color:#c4474c}
    .metric-card.orange .metric-card__value{color:#9b7a2f}
</style>
@endsection

@section('content')
<h1 style="margin-bottom:24px">Painel de Gestão</h1>

<div class="dashboard-cards">
    <div class="metric-card">
        <span class="metric-card__label">Total de alunos</span>
        <div class="metric-card__value">{{ $alunos_count }}</div>
    </div>
    <div class="metric-card green">
        <span class="metric-card__label">Mensalidades em dia</span>
        <div class="metric-card__value">{{ $pagamentos_em_dia }}</div>
    </div>
    <div class="metric-card red">
        <span class="metric-card__label">Mensalidades atrasadas</span>
        <div class="metric-card__value">{{ $pagamentos_atrasados }}</div>
    </div>
    <div class="metric-card orange">
        <span class="metric-card__label">Vencem hoje</span>
        <div class="metric-card__value">{{ $pagamentos_vencendo_hoje }}</div>
    </div>
    <div class="metric-card">
        <span class="metric-card__label">Graduações (45 dias)</span>
        <div class="metric-card__value">{{ $proximas_graduacoes }}</div>
    </div>
    <div class="metric-card">
        <span class="metric-card__label">Filiais visíveis</span>
        <div class="metric-card__value">{{ $filiais_count }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">Visão imediata de gestão</div>
    <div class="card-body">
        <p class="text-muted mb-4">Clique em um aluno para ver detalhes completos e modificar informações.</p>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Filial</th>
                    <th>Mensalidade</th>
                    <th>Faixa/Grau</th>
                    <th>Última graduação</th>
                    <th>Próxima (projeção)</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                @forelse($alunos_painel as $item)
                    <tr>
                        <td><strong>{{ $item['nome'] }}</strong></td>
                        <td>{{ $item['filial'] }}</td>
                        <td>{{ $item['mensalidade_label'] }}</td>
                        <td>{{ $item['faixa'] }} / {{ $item['grau'] }}</td>
                        <td>{{ optional($item['data_ultima_graduacao'])->format('d/m/Y') }}</td>
                        <td>{{ optional($item['proximo_vencimento'])->format('d/m/Y') }}</td>
                        <td><a href="{{ route('alunos.show', $item['id']) }}">Ver aluno</a></td>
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
@endsection
