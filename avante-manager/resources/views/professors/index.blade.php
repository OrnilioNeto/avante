@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h1>Professores</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('professors.create') }}" class="btn btn-primary">+ Novo Professor</a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-sm align-middle">
    <thead>
    <tr>
        <th>Nome</th>
        <th>CPF</th>
        <th>Telefone</th>
        <th>Email</th>
        <th>Faixa/Grau</th>
        <th>Filial</th>
        <th>Ações</th>
    </tr>
    </thead>
    <tbody>
    @forelse($professores as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->cpf }}</td>
            <td>{{ $p->telefone }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->faixa }} / {{ $p->grau }}</td>
            <td>{{ $p->filial?->nome }}</td>
            <td>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('professors.edit', $p) }}">Editar</a>
                @else
                    <span>-</span>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Nenhum professor cadastrado.</td>
        </tr>
    @endforelse
    </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
