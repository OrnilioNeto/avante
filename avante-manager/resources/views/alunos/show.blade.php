@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
@endsection

@section('content')
<div class="dashboard-shell">
    <section class="dashboard-hero" style="border-radius:12px;padding:18px">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Aluno</span>
                <h1>{{ $aluno->nome }}</h1>
                <p>{{ $aluno->filial?->nome ?: 'Sem filial' }} • {{ $aluno->faixa }} / {{ $aluno->grau }}</p>
                <div class="dashboard-actions">
                    <a href="{{ route('alunos.edit', $aluno) }}" class="primary">Editar aluno</a>
                    <a href="{{ route('alunos.index') }}" class="secondary">Voltar</a>
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Status</span>
                    <span class="hero-stat__value">{{ $aluno->status }}</span>
                    <span class="hero-stat__hint">Informação principal do aluno</span>
                </div>
            </div>
        </div>
    </section>

@if(session('success'))
    <div class="alert" style="margin-bottom:18px">{{ session('success') }}</div>
@endif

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

<div class="card mb-4">
    <div class="card-header">Programação de Treino</div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Horário Treino</strong>{{ $aluno->horarioTreino?->descricao }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Modalidades</strong>{{ implode(', ', $aluno->modalidades ?? []) ?: '-' }}</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Informações de Graduação</div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Faixa/Grau atual</strong>{{ $aluno->faixa }} / {{ $aluno->grau }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Última Graduação</strong>{{ optional($aluno->data_ultima_graduacao)->format('d/m/Y') ?: '-' }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Próxima (projeção)</strong>{{ optional($proximaGraduacao)->format('d/m/Y') ?: '-' }} @if($monthsToNext)<span class="badge" style="margin-left:6px">{{ $monthsToNext }} meses</span>@endif</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Status</strong>{{ $aluno->status }}</div>
        </div>
    </div>
</div>

@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<div class="card mb-4">
    <div class="card-header">Registrar Graduação</div>
    <div class="card-body">
        <div class="alert" style="margin-bottom:16px">Use este formulário para registrar mudança de faixa ou ganho de grau. O sistema salva o histórico e atualiza o aluno automaticamente.</div>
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
                <textarea name="observacao" class="form-control" rows="3" placeholder="Opcional: detalhe da graduação, evento, exame, etc.">{{ old('observacao') }}</textarea>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">Histórico de Graduações</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                <tr>
                    <th>Data</th>
                    <th>De</th>
                    <th>Para</th>
                    <th>Registrado por</th>
                    <th>Observação</th>
                </tr>
                </thead>
                <tbody>
                @forelse($aluno->graduacoes as $graduacao)
                    <tr>
                        <td>{{ optional($graduacao->graduado_em)->format('d/m/Y') }}</td>
                        <td>{{ $graduacao->faixa_anterior }} / {{ $graduacao->grau_anterior }}</td>
                        <td>{{ $graduacao->faixa_nova }} / {{ $graduacao->grau_novo }}</td>
                        <td>{{ $graduacao->usuario?->name ?: '-' }}</td>
                        <td>{{ $graduacao->observacao ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Nenhuma graduação registrada.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Informações Financeiras</div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Valor Mensalidade</strong>R$ {{ number_format((float) $aluno->valor_mensalidade, 2, ',', '.') }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Dia da Mensalidade</strong>{{ $aluno->dia_mensalidade }}º dia do mês</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Status da Mensalidade</strong><span class="badge">{{ $mensalidadeStatus['label'] }}</span></div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Próximo Vencimento</strong>{{ optional($mensalidadeStatus['next_due'])->format('d/m/Y') }}</div>
        </div>
    </div>
</div>

@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<div class="card mb-4">
    <div class="card-header">Registrar Pagamento da Mensalidade</div>
    <div class="card-body">
        <div class="alert" style="margin-bottom:16px">Registre aqui cada pagamento mensal do aluno. O histórico fica salvo por mês de referência.</div>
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
                <textarea name="observacao" class="form-control" rows="3" placeholder="Opcional: PIX, dinheiro, cartão, desconto, etc.">{{ old('observacao') }}</textarea>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">Histórico de Mensalidades</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                <tr>
                    <th>Referência</th>
                    <th>Vencimento</th>
                    <th>Pago em</th>
                    <th>Valor</th>
                    <th>Registrado por</th>
                    <th>Observação</th>
                </tr>
                </thead>
                <tbody>
                @forelse($aluno->mensalidades as $mensalidade)
                    <tr>
                        <td>{{ optional($mensalidade->referencia_mes)->format('m/Y') }}</td>
                        <td>{{ optional($mensalidade->vencimento_em)->format('d/m/Y') }}</td>
                        <td>{{ optional($mensalidade->pago_em)->format('d/m/Y') }}</td>
                        <td>R$ {{ number_format((float) $mensalidade->valor, 2, ',', '.') }}</td>
                        <td>{{ $mensalidade->usuario?->name ?: '-' }}</td>
                        <td>{{ $mensalidade->observacao ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Nenhuma mensalidade registrada.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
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

    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px">
        <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('alunos.index') }}" class="btn btn-outline-danger">Voltar</a>
    </div>
</div>
@endsection
