@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .presenca-top-grid {
        display: grid;
        grid-template-columns: minmax(0, 330px) minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    .presenca-qr-box {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    .presenca-qr-box img {
        width: 100%;
        max-width: 260px;
        height: auto;
        display: block;
        background: #fff;
        border: 1px solid #dde5dc;
        border-radius: 16px;
        padding: 8px;
    }
    .presenca-qr-box.is-inativo img {
        opacity: .28;
        filter: grayscale(1);
    }
    .presenca-qr-aviso {
        width: 100%;
        text-align: center;
        border-radius: 14px;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
    }
    .presenca-qr-aviso.is-ativo {
        background: #effaf1;
        border: 1px solid #bfe5c5;
        color: #1f5e2b;
    }
    .presenca-qr-aviso.is-inativo {
        background: #fff5e2;
        border: 1px solid #f1dca8;
        color: #8a6418;
    }
    .presenca-qr-url {
        width: 100%;
        font-size: 11.5px;
        color: #5c6b61;
        word-break: break-all;
        background: #f8faf7;
        border: 1px solid #e3ebe3;
        border-radius: 10px;
        padding: 8px 10px;
        text-align: center;
    }
    .presenca-lista-table td {
        vertical-align: top;
    }
    .presenca-obs {
        max-width: 300px;
        white-space: normal;
        line-height: 1.45;
        font-size: 13px;
    }
    .presenca-acoes-rapidas {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }
    .presenca-acoes-rapidas form {
        display: inline-flex;
        margin: 0;
    }
    .presenca-meta-info {
        margin-top: 14px;
        font-size: 12.5px;
        color: #5c6b61;
        line-height: 1.55;
    }
    @media (max-width: 860px) {
        .presenca-top-grid {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        nav, .no-print, .presenca-top-grid .presenca-acoes-card, .presenca-acoes-rapidas {
            display: none !important;
        }
        body { background: #fff !important; }
        main { padding: 0 !important; max-width: none !important; }
        .dashboard-hero { box-shadow: none !important; background: #fff !important; color: #111 !important; border: 1px solid #ccc; }
        .dashboard-hero h1, .dashboard-hero p, .dashboard-hero__eyebrow { color: #111 !important; }
        .card { box-shadow: none !important; border: 1px solid #ccc !important; }
        .presenca-top-grid { display: block !important; }
        .presenca-top-grid .card { margin-bottom: 14px; }
    }
</style>
@endsection

@section('content')
@inject('presencaService', 'App\Support\PresencaService')

<div class="dashboard-shell">
    <section class="dashboard-hero">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Lista de presença</span>
                <h1>{{ $lista->filial?->nome ?: 'Academia' }} — {{ optional($lista->data)->format('d/m/Y') }}</h1>
                <p>
                    Horário: <strong>{{ $lista->horarioTreino?->descricao ?: 'Todos os horários' }}</strong>.
                    @if($lista->estaFechada())
                        Lista fechada em {{ $presencaService->formatarDataHoraLocal($lista->fechada_em) }}.
                    @else
                        Lista aberta. O QR Code é o fixo da unidade: os alunos escaneiam o QR da parede e a presença entra na lista de hoje (ou nesta lista, se ela for a lista de hoje correspondente).
                    @endif
                </p>
                <div class="dashboard-actions no-print">
                    <a href="{{ route('presencas.unidade.qr', $lista->filial) }}" class="primary">Abrir pôster / Imprimir QR</a>
                    <a href="{{ route('galeria.index', ['filial_id' => $lista->filial_id, 'data' => optional($lista->data)->format('Y-m-d')]) }}" class="secondary">Fotos do treino</a>
                    <a href="{{ route('presencas.index') }}" class="secondary">Voltar para listas</a>
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Presentes</span>
                    <span class="hero-stat__value">{{ $resumo['presentes'] }}</span>
                    <span class="hero-stat__hint">{{ $resumo['confirmados_esperados'] }} de {{ $resumo['esperados'] }} esperados</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat__label">Esperados</span>
                    <span class="hero-stat__value">{{ $resumo['esperados'] }}</span>
                    <span class="hero-stat__hint">Alunos ativos da unidade/horário</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat__label">Faltantes</span>
                    <span class="hero-stat__value">{{ $resumo['faltantes'] }}</span>
                    <span class="hero-stat__hint">Ainda sem OK</span>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Corrija os erros:</strong>
            <ul style="margin:6px 0 0 18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="presenca-top-grid">
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
                <span>QR Code fixo da unidade</span>
                <span class="badge badge-success">Fixo — não muda por lista/dia</span>
            </div>
            <div class="card-body">
                <div class="presenca-qr-box">
                    <img src="{{ $qrDataUri }}" alt="QR Code fixo para confirmar presença em {{ $lista->filial?->nome }}">
                    <div class="presenca-qr-aviso is-ativo">QR fixo de {{ $lista->filial?->nome ?: 'academia' }} — imprima e cole na parede</div>
                    <div class="presenca-qr-url">{{ $urlQr }}</div>
                </div>
                <p class="text-muted" style="margin:14px 0 0;font-size:12.5px;line-height:1.5">
                    O aluno escaneia o QR fixo da parede, faz login (se ainda não estiver logado) e confirma a presença.
                    A presença entra automaticamente na lista de hoje; este QR permanece o mesmo entre dias e listas e só muda se você clicar em “Gerar novo QR”.
                </p>
            </div>
        </div>

        <div class="card presenca-acoes-card no-print">
            <div class="card-header">Resumo e ações</div>
            <div class="card-body">
                <div class="summary-grid">
                    <div class="summary-card">
                        <span class="summary-card__label">Confirmados</span>
                        <div class="summary-card__value">{{ $resumo['confirmados_esperados'] }}</div>
                        <div class="summary-card__sub">Alunos esperados com presença confirmada.</div>
                    </div>
                    <div class="summary-card">
                        <span class="summary-card__label">Faltantes</span>
                        <div class="summary-card__value">{{ $resumo['faltantes'] }}</div>
                        <div class="summary-card__sub">Marque OK manualmente para quem não conseguiu escanear.</div>
                    </div>
                    <div class="summary-card">
                        <span class="summary-card__label">Visitantes</span>
                        <div class="summary-card__value">{{ $resumo['visitantes'] }}</div>
                        <div class="summary-card__sub">Alunos de outras unidades que treinaram aqui.</div>
                    </div>
                    <div class="summary-card">
                        <span class="summary-card__label">Fora do horário</span>
                        <div class="summary-card__value">{{ $resumo['fora_horario'] }}</div>
                        <div class="summary-card__sub">Alunos da unidade em outro horário.</div>
                    </div>
                </div>

                <div class="presenca-acoes-rapidas">
                    <a href="{{ route('presencas.unidade.qr', $lista->filial) }}" class="btn btn-primary btn-sm">Abrir pôster / Imprimir QR</a>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">Imprimir lista</button>
                    <form method="POST" action="{{ route('presencas.unidade.regenerar-qr', $lista->filial) }}" onsubmit="return confirm('Gerar um novo QR para esta unidade? O QR já impresso na parede deixará de funcionar.')">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Gerar novo QR</button>
                    </form>
                    @if($lista->estaFechada())
                        <form method="POST" action="{{ route('presencas.reabrir', $lista) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">Reabrir lista</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('presencas.fechar', $lista) }}" onsubmit="return confirm('Fechar a lista? O QR Code deixará de aceitar novos check-ins e a marcação manual será bloqueada até reabrir.')">
                            @csrf
                            <button type="submit" class="btn btn-danger-soft btn-sm">Fechar lista</button>
                        </form>
                    @endif
                </div>

                <div class="presenca-meta-info">
                    @if($lista->automatica)
                        <div><strong>Origem:</strong> lista criada automaticamente a partir de um check-in em outra unidade.</div>
                    @endif
                    @if($lista->criadaPor)
                        <div><strong>Criada por:</strong> {{ $lista->criadaPor->name }}</div>
                    @endif
                    @if($lista->estaFechada() && $lista->fechadaPor)
                        <div><strong>Fechada por:</strong> {{ $lista->fechadaPor->name }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Alunos e presenças</span>
            <span style="display:flex;gap:8px;flex-wrap:wrap">
                <span class="badge badge-neutral">{{ count($linhas) }} aluno{{ count($linhas) === 1 ? '' : 's' }}</span>
                @if($lista->estaFechada())
                    <span class="badge badge-danger">Lista fechada</span>
                @else
                    <span class="badge badge-success">Lista aberta</span>
                @endif
            </span>
        </div>
        <div class="card-body">
            <p class="text-muted no-print" style="margin:0 0 14px;font-size:13px">
                Use <strong>Marcar OK</strong> para os alunos que não conseguiram escanear o QR Code. Presenças confirmadas por QR aparecem com origem <strong>QR Code</strong>; marcações manuais com origem <strong>Manual</strong>; presenças reconhecidas em fotos do treino aparecem com origem <strong>Foto</strong>.
            </p>
            <div class="table-responsive">
                <table class="table table-sm align-middle presenca-lista-table">
                    <thead>
                    <tr>
                        <th>Aluno</th>
                        <th>Unidade</th>
                        <th>Situação</th>
                        <th>Origem</th>
                        <th>Registro</th>
                        <th>Observação</th>
                        <th class="no-print">Ação</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($linhas as $linha)
                        @php
                            $presenca = $linha['presenca'];
                            $treinouOutraUnidade = $linha['presente']
                                && $linha['unidade_treino']
                                && $linha['unidade_treino'] !== $linha['unidade_aluno'];
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $linha['aluno']->nome }}</strong>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:5px">
                                    @if($linha['visita'])
                                        <span class="badge badge-warning">Visitante</span>
                                    @endif
                                    @if($linha['fora_do_horario'])
                                        <span class="badge badge-warning">Fora do horário</span>
                                    @endif
                                    @if($linha['aluno']->status !== 'ativo')
                                        <span class="badge badge-neutral">{{ ucfirst($linha['aluno']->status) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{ $linha['unidade_aluno'] }}
                                @if($treinouOutraUnidade && !$linha['visita'])
                                    <div style="margin-top:5px">
                                        <span class="badge badge-warning">Treinou em {{ $linha['unidade_treino'] }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($linha['presente'])
                                    <span class="badge badge-success">OK</span>
                                @else
                                    <span class="badge badge-neutral">Pendente</span>
                                @endif
                            </td>
                            <td>
                                @if($linha['presente'])
                                    @php
                                        $origemPresenca = $linha['origem'] ?? 'qr';
                                        $origemLabel = $origemPresenca === 'manual' ? 'Manual' : ($origemPresenca === 'facial' ? 'Foto' : 'QR Code');
                                        $origemBadge = $origemPresenca === 'manual' ? 'badge-neutral' : ($origemPresenca === 'facial' ? 'badge-warning' : 'badge-success');
                                    @endphp
                                    <span class="badge {{ $origemBadge }}">{{ $origemLabel }}</span>
                                    @if(in_array($origemPresenca, ['manual', 'facial'], true) && !empty($linha['registrado_por']))
                                        <div style="font-size:11.5px;color:#5c6b61;margin-top:4px">por {{ $linha['registrado_por'] }}</div>
                                    @endif
                                    @if($origemPresenca === 'facial' && !empty($linha['galeria_foto_id']))
                                        <div style="margin-top:4px">
                                            <a href="{{ route('galeria.foto', $linha['galeria_foto_id']) }}" target="_blank" rel="noopener" style="font-size:11.5px;font-weight:700">Ver foto</a>
                                        </div>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td style="white-space:nowrap">
                                {{ $linha['presente'] ? $presencaService->formatarDataHoraLocal($linha['registrado_em']) : '-' }}
                            </td>
                            <td class="presenca-obs">{{ $linha['observacao'] ?: '-' }}</td>
                            <td class="no-print">
                                @if($linha['presente'])
                                    <form method="POST" action="{{ route('presencas.toggle', [$lista, $linha['aluno']->id]) }}" onsubmit="return confirm('Desmarcar a presença de {{ addslashes($linha['aluno']->nome) }}?')" style="margin:0">
                                        @csrf
                                        <button type="submit" class="btn btn-danger-soft btn-sm" @disabled($lista->estaFechada())>Desmarcar</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('presencas.toggle', [$lista, $linha['aluno']->id]) }}" style="margin:0">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm" @disabled($lista->estaFechada())>Marcar OK</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Nenhum aluno ativo encontrado para esta unidade/horário.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($lista->estaFechada())
                <p class="text-muted no-print" style="margin:12px 0 0;font-size:12.5px">A lista está fechada. Reabra a lista para alterar presenças.</p>
            @endif
        </div>
    </div>
</div>
@endsection
