@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
@endsection

@section('content')
<div class="dashboard-shell">
    <section class="dashboard-hero" style="border-radius:12px;padding:18px">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Alunos</span>
                <h1>Alunos</h1>
                <p>Gerencie registros, edite detalhes e insira novos alunos rapidamente.</p>
                <div class="dashboard-actions">
                    <a href="{{ route('alunos.create') }}" class="primary">+ Novo aluno</a>
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Total</span>
                    <span class="hero-stat__value">{{ $alunos->count() }}</span>
                    <span class="hero-stat__hint">Registros visíveis nesta lista</span>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert" style="background:#f0fdf4;border-color:#86efac;color:#166534">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
        <table class="table table-sm align-middle">
    <thead>
    <tr>
        <th>Nome</th>
        <th>Telefone</th>
        <th>Email</th>
        <th>Faixa/Grau</th>
        <th>Dia Mens.</th>
        <th>Horário</th>
        <th>Filial</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>
    </thead>
    <tbody>
    @forelse($alunos as $a)
        @php
            $statusClass = $a->status === 'ativo' ? 'ok' : ($a->status === 'pausado' ? 'warning' : 'late');
        @endphp
        <tr>
            <td>{{ $a->nome }}</td>
            <td>{{ $a->telefone }}</td>
            <td>{{ $a->email }}</td>
            <td>{{ \App\Support\GraduacaoFaixas::nome($a->faixa) }} / {{ $a->grau }}</td>
            <td>{{ $a->dia_mensalidade }}</td>
            <td>{{ $a->horarioTreino?->descricao }}</td>
            <td>{{ $a->filial?->nome }}</td>
            <td><span class="data-chip {{ $statusClass }}">{{ ucfirst($a->status) }}</span></td>
            <td>
                <div class="table-actions">
                    <a href="{{ route('alunos.edit', $a) }}" class="btn btn-secondary btn-sm">Editar</a>
                    <a href="{{ route('alunos.show', $a) }}" class="btn btn-outline-primary btn-sm">Detalhes</a>
                    <form method="POST" action="{{ route('alunos.status.toggle', $a) }}" onsubmit="return confirm('{{ $a->status === 'ativo' ? 'Desativar este aluno?' : 'Reativar este aluno?' }}')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $a->status === 'ativo' ? 'btn-danger-soft' : 'btn-primary' }}">
                            {{ $a->status === 'ativo' ? 'Desativar' : 'Reativar' }}
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9">Nenhum aluno cadastrado.</td>
        </tr>
    @endforelse
    </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
