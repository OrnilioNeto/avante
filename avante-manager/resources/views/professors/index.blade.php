@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <span class="page-eyebrow">Cadastros</span>
        <h1 class="page-title">Professores</h1>
        <p class="page-subtitle">Gerencie os professores cadastrados, seus dados de contato, graduação e filial principal.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="page-actions">
            <a href="{{ route('professors.create') }}" class="btn btn-primary">+ Novo Professor</a>
        </div>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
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
                        <td><strong>{{ $p->name }}</strong></td>
                        <td>{{ $p->cpf }}</td>
                        <td>{{ $p->telefone }}</td>
                        <td>{{ $p->email }}</td>
                        <td><span class="badge badge-neutral">{{ \App\Support\GraduacaoFaixas::nome($p->faixa) }} / {{ $p->grau }}</span></td>
                        <td>{{ $p->filial?->nome ?: '-' }}</td>
                        <td>
                            <div class="table-actions">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('professors.edit', $p) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-muted">Nenhum professor cadastrado.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
