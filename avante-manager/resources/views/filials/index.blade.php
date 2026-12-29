@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <span class="page-eyebrow">Cadastros</span>
        <h1 class="page-title">Academias</h1>
        <p class="page-subtitle">Gerencie as unidades, endereços, professores responsáveis e o status de cada academia.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="page-actions">
            <a href="{{ route('filials.create') }}" class="btn btn-primary">+ Nova Academia</a>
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
                        <td><strong>{{ $f->nome }}</strong></td>
                        <td><span class="badge badge-neutral">{{ $f->is_filial ? 'Filial' : 'Matriz' }}</span></td>
                        <td>{{ $f->cidade ?: '-' }}</td>
                        <td>{{ $f->telefone ?: '-' }}</td>
                        <td>
                            @forelse($f->professoresResponsaveis as $prof)
                                <span>{{ $prof->name }}</span>@if(!$loop->last), @endif
                            @empty
                                <span class="text-muted">Sem vínculo</span>
                            @endforelse
                        </td>
                        <td>
                            <span class="badge {{ $f->status === 'ativo' ? 'badge-success' : 'badge-neutral' }}">{{ ucfirst($f->status) }}</span>
                        </td>
                        <td>
                            <div class="table-actions">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('filials.edit', $f) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-muted">Nenhuma academia cadastrada.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
