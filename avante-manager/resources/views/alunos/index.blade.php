@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h1>Alunos</h1>
    <a href="{{ route('alunos.create') }}" class="btn btn-primary">+ Novo aluno</a>
</div>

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
