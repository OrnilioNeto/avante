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
        <th>Ações</th>
    </tr>
    </thead>
    <tbody>
    @forelse($alunos as $a)
        <tr>
            <td>{{ $a->nome }}</td>
            <td>{{ $a->telefone }}</td>
            <td>{{ $a->email }}</td>
            <td>{{ $a->faixa }} / {{ $a->grau }}</td>
            <td>{{ $a->dia_mensalidade }}</td>
            <td>{{ $a->horarioTreino?->descricao }}</td>
            <td>{{ $a->filial?->nome }}</td>
            <td>
                <a href="{{ route('alunos.edit', $a) }}">Editar</a>
                |
                <a href="{{ route('alunos.show', $a) }}">Detalhes</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Nenhum aluno cadastrado.</td>
        </tr>
    @endforelse
    </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
