@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
@endsection

@section('content')
<div class="dashboard-shell">
    <section class="dashboard-hero">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Presenças</span>
                <h1>Listas de presença com QR Code</h1>
                <p>Crie a lista de presença do treino, exiba o QR Code na academia e acompanhe os check-ins. Alunos que não conseguirem escanear podem ser marcados com OK manualmente pelo professor.</p>
                <div class="dashboard-actions">
                    <a href="{{ route('alunos.index') }}" class="secondary">Ver alunos</a>
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('parametros.index') }}" class="secondary">Horários e parâmetros</a>
                    @endif
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Hoje</span>
                    <span class="hero-stat__value" style="font-size:20px">{{ $hoje->format('d/m/Y') }}</span>
                    <span class="hero-stat__hint">Data no fuso da academia</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat__label">Listas</span>
                    <span class="hero-stat__value">{{ $listas->count() }}</span>
                    <span class="hero-stat__hint">Listas encontradas no filtro</span>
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

    <div class="card">
        <div class="card-header">Abrir nova lista de presença</div>
        <div class="card-body">
            @if($filiais->isEmpty())
                <p class="text-muted" style="margin:0">Nenhuma unidade disponível para a sua conta.</p>
            @else
                <form method="POST" action="{{ route('presencas.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;align-items:end">
                    @csrf
                    <div>
                        <label class="form-label" for="filial_id">Unidade</label>
                        <select name="filial_id" id="filial_id" class="form-select" required>
                            @foreach($filiais as $filial)
                                <option value="{{ $filial->id }}" @selected((int) old('filial_id', $filiais->first()->id) === (int) $filial->id)>{{ $filial->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="data">Data</label>
                        <input type="date" name="data" id="data" class="form-control" value="{{ old('data', $hoje->toDateString()) }}" required>
                    </div>
                    <div>
                        <label class="form-label" for="horario_treino_id">Horário</label>
                        <select name="horario_treino_id" id="horario_treino_id" class="form-select">
                            <option value="">Todos os horários</option>
                            @foreach($horarios as $horario)
                                <option value="{{ $horario->id }}" @selected((string) old('horario_treino_id') === (string) $horario->id)>{{ $horario->descricao }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" style="width:100%">Abrir lista e gerar QR</button>
                    </div>
                </form>
                <p class="text-muted" style="margin:12px 0 0;font-size:12.5px">
                    O QR Code funciona somente na data da lista. O aluno escaneia com a câmera do celular, entra na conta de aluno e confirma a presença.
                    Check-ins feitos em outra unidade também são lançados na lista da unidade do aluno, com observação.
                </p>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Listas de presença</span>
            <form method="GET" action="{{ route('presencas.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end">
                <div>
                    <label class="form-label" style="margin-bottom:4px;font-size:11px">Unidade</label>
                    <select name="filial_id" class="form-select" style="min-height:36px;padding:6px 10px;font-size:13px">
                        <option value="">Todas</option>
                        @foreach($filiais as $filial)
                            <option value="{{ $filial->id }}" @selected((string) request('filial_id') === (string) $filial->id)>{{ $filial->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" style="margin-bottom:4px;font-size:11px">Data</label>
                    <input type="date" name="data" value="{{ request('data') }}" style="min-height:36px;padding:6px 10px;font-size:13px;width:auto">
                </div>
                <div>
                    <label class="form-label" style="margin-bottom:4px;font-size:11px">Status</label>
                    <select name="status" class="form-select" style="min-height:36px;padding:6px 10px;font-size:13px">
                        <option value="">Todos</option>
                        <option value="aberta" @selected(request('status') === 'aberta')>Aberta</option>
                        <option value="fechada" @selected(request('status') === 'fechada')>Fechada</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Filtrar</button>
                @if(request()->hasAny(['filial_id', 'data', 'status']))
                    <a href="{{ route('presencas.index') }}" class="btn btn-outline-secondary btn-sm">Limpar</a>
                @endif
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                    <tr>
                        <th>Data</th>
                        <th>Unidade</th>
                        <th>Horário</th>
                        <th>Presenças</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($listas as $lista)
                        @php($ehHoje = optional($lista->data)->toDateString() === $hoje->toDateString())
                        <tr>
                            <td>
                                <strong>{{ optional($lista->data)->format('d/m/Y') }}</strong>
                                @if($ehHoje)<span class="badge badge-success" style="margin-left:6px">Hoje</span>@endif
                            </td>
                            <td>
                                {{ $lista->filial?->nome ?: '-' }}
                                @if($lista->automatica)
                                    <span class="badge badge-neutral" title="Criada automaticamente pelo check-in em outra unidade">Automática</span>
                                @endif
                            </td>
                            <td>{{ $lista->horarioTreino?->descricao ?: 'Todos os horários' }}</td>
                            <td><span class="badge badge-neutral">{{ $lista->presencas_count }} check-in{{ $lista->presencas_count === 1 ? '' : 's' }}</span></td>
                            <td>
                                @if($lista->estaFechada())
                                    <span class="badge badge-danger">Fechada</span>
                                @else
                                    <span class="badge badge-success">Aberta</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('presencas.show', $lista) }}" class="btn btn-primary btn-sm">Abrir lista</a>
                                    <a href="{{ route('presencas.qr.exibir', $lista) }}" class="btn btn-secondary btn-sm">Exibir QR</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Nenhuma lista de presença encontrada. Abra a primeira lista acima para gerar o QR Code.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
