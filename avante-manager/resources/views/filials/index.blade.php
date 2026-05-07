@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h1>Academias</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('filials.create') }}" class="btn btn-primary">+ Nova Academia</a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-sm align-middle">
    <thead>
    <tr>
        <th>Nome</th>
        <th>Tipo</th>
        <th>Cidade</th>
        <th>Telefone</th>
        <th>Professores Responsáveis</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>
    </thead>
    <tbody>
    @forelse($filials as $f)
        <tr>
            <td>{{ $f->nome }}</td>
            <td>{{ $f->is_filial ? 'Filial' : 'Matriz' }}</td>
            <td>{{ $f->cidade }}</td>
            <td>{{ $f->telefone }}</td>
            <td>
                @forelse($f->professoresResponsaveis as $prof)
                    <span>{{ $prof->name }}</span>@if(!$loop->last), @endif
                @empty
                    <span>Sem vínculo</span>
                @endforelse
            </td>
            <td>{{ $f->status }}</td>
            <td>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('filials.edit', $f) }}">Editar</a>
                @else
                    <span>-</span>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Nenhuma academia cadastrada.</td>
        </tr>
    @endforelse
    </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
