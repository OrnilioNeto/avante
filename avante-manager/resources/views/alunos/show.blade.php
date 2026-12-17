@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .aluno-hero {
        background: linear-gradient(135deg, #2f6b32 0%, #1a3d1e 50%, #0f1511 100%);
        color: #fff;
        padding: 60px 40px;
        border-radius: 16px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
    }
    .aluno-hero::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .aluno-hero-content {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 40px;
        align-items: center;
    }
    .aluno-hero h1 {
        font-size: 42px;
        margin: 0 0 12px;
        font-weight: 900;
        line-height: 1.1;
    }
    .aluno-hero-badge {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 18px;
        backdrop-filter: blur(10px);
    }
    .aluno-hero-quote {
        font-size: 18px;
        font-style: italic;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 500px;
        margin-bottom: 16px;
    }
    .aluno-hero-meta {
        display: flex;
        gap: 24px;
        font-size: 14px;
    }
    .aluno-hero-stat {
        display: flex;
        flex-direction: column;
    }
    .aluno-hero-stat span:first-child {
        opacity: 0.8;
        font-size: 12px;
        margin-bottom: 4px;
    }
    .aluno-hero-stat span:last-child {
        font-size: 16px;
        font-weight: 700;
    }
    .aluno-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    .aluno-card-main {
        grid-column: span 2;
    }
    .aluno-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.06);
        transition: all 0.3s ease;
    }
    .aluno-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    .aluno-card-title {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6a7a6d;
        margin-bottom: 12px;
    }
    .aluno-card-value {
        font-size: 32px;
        font-weight: 900;
        color: #1d281f;
        margin-bottom: 8px;
    }
    .aluno-card-hint {
        font-size: 13px;
        color: #8a9b8d;
        line-height: 1.5;
    }
    .aluno-card-status-ok {
        border-left: 4px solid #48a868;
        background: linear-gradient(135deg, rgba(72,168,104,.08) 0%, rgba(72,168,104,.02) 100%);
    }
    .aluno-card-status-warning {
        border-left: 4px solid #f59e0b;
        background: linear-gradient(135deg, rgba(245,158,11,.08) 0%, rgba(245,158,11,.02) 100%);
    }
    .aluno-card-status-late {
        border-left: 4px solid #c7515b;
        background: linear-gradient(135deg, rgba(199,81,91,.08) 0%, rgba(199,81,91,.02) 100%);
    }
    .aluno-progress-bar {
        width: 100%;
        height: 8px;
        background: #e0e8db;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 12px;
    }
    .aluno-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #2f6b32 0%, #7e1d3d 100%);
        transition: width 0.3s ease;
    }
    @media (max-width: 768px) {
        .aluno-card-grid {
            grid-template-columns: 1fr;
        }
        .aluno-card-main {
            grid-column: span 1;
        }
        .aluno-hero-content {
            grid-template-columns: 1fr;
        }
        .aluno-hero {
            padding: 40px 24px;
        }
        .aluno-hero h1 {
            font-size: 32px;
        }
    }
</style>
@endsection

@section('content')
@php
    $statusMensalidade = $mensalidadeStatus ?? ['label' => 'Sem dados', 'class' => 'neutral', 'next_due' => null, 'days_left' => null, 'alert' => false];
    $alunoViewOnly = auth()->user()?->isAluno() ?? false;
    $frases = [
        '"A consistência vence a resistência. No tatame e na vida."',
        '"Não é sobre ser melhor que os outros. É sobre ser melhor que você era ontem."',
        '"O Jiu-Jitsu é xadrez corporal. Cada movimento tem um propósito."',
        '"Faixa preta é apenas o início da jornada."',
        '"No tatame, não há atalhos. Apenas dedicação e disciplina."',
        '"Você é mais forte do que pensa. Venha treinar e descubra."',
    ];
    $fraseAleatoria = $frases[array_rand($frases)];
@endphp

<div class="dashboard-shell">
    <div class="aluno-hero">
        <div class="aluno-hero-content">
            <div>
                <div class="aluno-hero-badge">{{ $aluno->filial?->nome ?: 'Avante' }}</div>
                <h1>{{ $aluno->nome }}</h1>
                <p class="aluno-hero-quote">{{ $fraseAleatoria }}</p>
                <div class="aluno-hero-meta">
                    <div class="aluno-hero-stat">
                        <span>Faixa / Grau</span>
                        <span>{{ $aluno->faixa }} / {{ $aluno->grau }}</span>
                    </div>
                    <div class="aluno-hero-stat">
                        <span>Status</span>
                        <span>{{ ucfirst($aluno->status) }}</span>
                    </div>
                    @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                        <div class="aluno-hero-stat">
                            <span>Membro desde</span>
                            <span>{{ optional($aluno->data_inicio)->format('M/Y') }}</span>
                        </div>
                    @endif
                </div>
            </div>
            @if(!$alunoViewOnly && (auth()->user()?->isAdmin() || auth()->user()?->isProfessor()))
                <div style="display: flex; gap: 12px; flex-direction: column;">
                    <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-primary" style="white-space: nowrap;">Editar aluno</a>
                    <form method="POST" action="{{ route('alunos.status.toggle', $aluno) }}" onsubmit="return confirm('{{ $aluno->status === 'ativo' ? 'Desativar este aluno?' : 'Reativar este aluno?' }}')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="{{ $aluno->status === 'ativo' ? 'btn-danger-soft' : 'btn-primary' }}" style="white-space: nowrap; width: 100%;">
                            {{ $aluno->status === 'ativo' ? 'Desativar aluno' : 'Reativar aluno' }}
                        </button>
                    </form>
                    <a href="{{ route('alunos.index') }}" class="btn btn-outline-secondary" style="white-space: nowrap;">Voltar</a>
                </div>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert" style="margin-bottom:18px;background:#f0fdf4;border:1px solid #86efac;color:#166534">{{ session('success') }}</div>
    @endif

    <div class="aluno-card-grid">
        <div class="aluno-card aluno-card-main aluno-card-status-{{ $statusMensalidade['class'] }}">
            <span class="aluno-card-title">💰 Mensalidade</span>
            <div class="aluno-card-value">{{ $statusMensalidade['label'] }}</div>
            <div class="aluno-card-hint">
                📅 Próximo vencimento: <strong>{{ optional($statusMensalidade['next_due'])->format('d/m/Y') ?: 'sem data' }}</strong>
                <br>
                💵 Valor: <strong>R$ {{ number_format((float) $aluno->valor_mensalidade, 2, ',', '.') }}</strong> — Dia {{ $aluno->dia_mensalidade }}
            </div>
            @if($statusMensalidade['alert'])
                <div style="margin-top: 16px; padding: 12px; background: rgba(0,0,0,.05); border-radius: 8px; font-size: 13px;">
                    <strong>⚠️ Atenção:</strong>
                    @if($statusMensalidade['days_left'] !== null && $statusMensalidade['days_left'] > 0)
                        Faltam {{ $statusMensalidade['days_left'] }} dia{{ $statusMensalidade['days_left'] === 1 ? '' : 's' }} para vencer.
                    @elseif($statusMensalidade['days_left'] === 0)
                        O vencimento é hoje!
                    @else
                        Já venceu há {{ abs($statusMensalidade['days_left']) }} dia{{ abs($statusMensalidade['days_left']) === 1 ? '' : 's' }}.
                    @endif
                </div>
            @endif
        </div>

        <div class="aluno-card">
            <span class="aluno-card-title">🥋 Graduação</span>
            <div class="aluno-card-value">{{ $aluno->faixa }}</div>
            <div class="aluno-card-hint">
                Grau: <strong>{{ $aluno->grau }}</strong>
                <br>
                Última: {{ optional($aluno->data_ultima_graduacao)->format('d/m/Y') ?: 'sem registro' }}
            </div>
        </div>

        <div class="aluno-card">
            <span class="aluno-card-title">📚 Treinos</span>
            <div style="margin: 16px 0;">
                <div style="font-size: 13px; margin-bottom: 8px;"><strong>Horário:</strong> {{ $aluno->horarioTreino?->descricao ?: '-' }}</div>
                <div style="font-size: 13px;"><strong>Modalidades:</strong> {{ implode(', ', $aluno->modalidades ?? []) ?: '-' }}</div>
            </div>
        </div>
    </div>

    @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
    <div class="card mb-4">
        <div class="card-header">Informações Pessoais</div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Nome</strong>{{ $aluno->nome }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Data Nascimento</strong>{{ optional($aluno->data_nascimento)->format('d/m/Y') }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Telefone</strong>{{ $aluno->telefone }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Email</strong>{{ $aluno->email }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">CPF</strong>{{ $aluno->cpf ?: '-' }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Data Início</strong>{{ optional($aluno->data_inicio)->format('d/m/Y') }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Filial</strong>{{ $aluno->filial?->nome }}</div>
            </div>
        </div>
    </div>
    @endif


    @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
@php
    $professoresToApprove = \App\Models\User::whereHas('filiaisResponsaveis', function($q) use ($aluno) {
        $q->where('filial_id', $aluno->filial_id);
    })->where('role', 'professor')->get();
@endphp

@if($professoresToApprove->count() > 0)
<div class="card mb-4">
    <div class="card-header">Professores Responsáveis da Unidade</div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px">
            @foreach($professoresToApprove as $professor)
                <div style="border:1px solid #e0e0e0;border-radius:8px;padding:12px">
                    <div><strong style="color:#243126">{{ $professor->name }}</strong></div>
                    <div style="font-size:13px;color:#666;margin-top:4px">📧 {{ $professor->email }}</div>
                    <div style="font-size:13px;color:#666;margin-top:2px">📱 {{ $professor->telefone ?: '-' }}</div>
                    <div style="font-size:13px;color:#666;margin-top:2px">🥋 {{ $professor->faixa }} / {{ $professor->grau }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
    @endif


@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<div class="card mb-4">
    <div class="card-header">Registrar Graduação</div>
    <div class="card-body">
        <form method="POST" action="{{ route('alunos.graduacao.store', $aluno) }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Nova faixa</label>
                <input type="text" name="faixa_nova" class="form-control" value="{{ old('faixa_nova', $aluno->faixa) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Novo grau</label>
                <input type="number" name="grau_novo" min="0" max="20" class="form-control" value="{{ old('grau_novo', $aluno->grau) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Data da graduação</label>
                <input type="date" name="graduado_em" class="form-control" value="{{ old('graduado_em', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary" style="width:100%">Registrar graduação</button>
            </div>
            <div class="col-12">
                <label class="form-label">Observação</label>
                <textarea name="observacao" class="form-control" rows="2" placeholder="Opcional: detalhe da graduação, evento, exame, etc.">{{ old('observacao') }}</textarea>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">Histórico de Graduações</div>
    <div class="card-body">
        @if($aluno->graduacoes->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Data</th>
                        <th>De</th>
                        <th>Para</th>
                        @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                            <th>Registrado por</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($aluno->graduacoes as $graduacao)
                        <tr>
                            <td><strong>{{ optional($graduacao->graduado_em)->format('d/m/Y') }}</strong></td>
                            <td>{{ $graduacao->faixa_anterior }} / {{ $graduacao->grau_anterior }}</td>
                            <td>🥋 {{ $graduacao->faixa_nova }} / {{ $graduacao->grau_novo }}</td>
                            @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                                <td style="font-size:12px">{{ $graduacao->usuario?->name ?: '-' }}</td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center;padding:24px;color:#8a9b8d">Nenhuma graduação registrada ainda. Comece sua jornada! 🥋</div>
        @endif
    </div>
</div>



@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<div class="card mb-4">
    <div class="card-header">Registrar Pagamento da Mensalidade</div>
    <div class="card-body">
        <form method="POST" action="{{ route('alunos.mensalidade.store', $aluno) }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label class="form-label">Mês de referência</label>
                <input type="month" name="referencia_mes" class="form-control" value="{{ old('referencia_mes', now()->format('Y-m')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Data do pagamento</label>
                <input type="date" name="pago_em" class="form-control" value="{{ old('pago_em', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Valor</label>
                <input type="number" name="valor" step="0.01" min="0" class="form-control" value="{{ old('valor', $aluno->valor_mensalidade) }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary" style="width:100%">Registrar pagamento</button>
            </div>
            <div class="col-12">
                <label class="form-label">Observação</label>
                <textarea name="observacao" class="form-control" rows="2" placeholder="Opcional: PIX, dinheiro, cartão, desconto, etc.">{{ old('observacao') }}</textarea>
            </div>
        </form>
    </div>
</div>
@endif
    <div class="card-body">
        @if($aluno->mensalidades->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Referência</th>
                        <th>Vencimento</th>
                        <th>Pago em</th>
                        <th>Valor</th>
                        @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                            <th>Registrado por</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($aluno->mensalidades->take(6) as $mensalidade)
                        <tr>
                            <td>{{ optional($mensalidade->referencia_mes)->format('m/Y') }}</td>
                            <td>{{ optional($mensalidade->vencimento_em)->format('d/m/Y') }}</td>
                            <td>
                                @if($mensalidade->pago_em)
                                    <span style="color:#48a868;font-weight:700">{{ optional($mensalidade->pago_em)->format('d/m/Y') }}</span>
                                @else
                                    <span style="color:#c7515b">Não pago</span>
                                @endif
                            </td>
                            <td>R$ {{ number_format((float) $mensalidade->valor, 2, ',', '.') }}</td>
                            @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                                <td style="font-size:12px">{{ $mensalidade->usuario?->name ?: '-' }}</td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center;padding:24px;color:#8a9b8d">Nenhuma mensalidade registrada ainda.</div>
        @endif
    </div>
</div>


@if($aluno->tem_responsavel)
<div class="card mb-4">
    <div class="card-header">Informações do Responsável</div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Nome</strong>{{ $aluno->responsavel_nome }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">CPF</strong>{{ $aluno->responsavel_cpf }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Telefone</strong>{{ $aluno->responsavel_telefone }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Telefone 2</strong>{{ $aluno->responsavel_telefone2 ?: '-' }}</div>
        </div>
    </div>
</div>
@endif

@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px">
        <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('alunos.index') }}" class="btn btn-outline-danger">Voltar</a>
    </div>
@endif
</div>
@endsection
