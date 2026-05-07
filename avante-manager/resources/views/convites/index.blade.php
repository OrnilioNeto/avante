@extends('layouts.app')

@section('page_styles')
<style>
    .form-stack{display:grid;gap:14px}
    .form-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:14px}
    .field-12{grid-column:1/-1}
    .field-6{grid-column:span 6}
    .field-4{grid-column:span 4}
    .field-3{grid-column:span 3}
    .field-2{grid-column:span 2}
    .chip-row{display:flex;flex-wrap:wrap;gap:10px}
    .chip{display:inline-flex;align-items:center;padding:9px 12px;border-radius:999px;background:#f3f7ff;border:1px solid #dce5f6;color:#2a3950;font-size:13px;font-weight:600}
    .form-check{display:flex;align-items:center;gap:8px;padding-top:8px}
    .form-check-input{width:16px;height:16px}
    @media (max-width: 980px){
        .field-6,.field-4,.field-3,.field-2{grid-column:1/-1}
    }
</style>
@endsection

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h1>Convites de Cadastro</h1>
</div>

@if(session('success'))
    <div class="alert" style="margin-bottom:18px">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-header">Gerar novo convite</div>
    <div class="card-body">
        <div class="alert" style="margin-bottom:16px">Gere um link público para cadastro de aluno. O link pode expirar por horas e também pode ser desativado manualmente.</div>
        <form method="POST" action="{{ route('convites.store') }}" class="row g-3 align-items-end">
            @csrf
            @if(auth()->user()->isAdmin())
                <div class="col-md-4">
                    <label class="form-label">Filial</label>
                    <select name="filial_id" class="form-select" required>
                        <option value="">Selecione...</option>
                        @foreach($filiais as $filial)
                            <option value="{{ $filial->id }}">{{ $filial->nome }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-md-3">
                <label class="form-label">Validade em horas</label>
                <input type="number" name="expires_in_hours" class="form-control" min="1" max="720" value="24" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Link ativo</label>
                <div class="form-check" style="padding-top:8px">
                    <input class="form-check-input" type="checkbox" name="active" value="1" checked>
                    <label class="form-check-label">Sim</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary" style="width:100%">Gerar link</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Links gerados</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                <tr>
                    <th>Filial</th>
                    <th>Link</th>
                    <th>Validade</th>
                    <th>Status</th>
                    <th>Criado por</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                @forelse($convites as $convite)
                    <tr>
                        <td>{{ $convite->filial?->nome ?: '-' }}</td>
                        <td>
                            <div style="display:flex;flex-direction:column;gap:8px">
                                <input type="text" id="link_{{ $convite->id }}" value="{{ url(route('convites.public.show', $convite->token)) }}" readonly style="padding:6px;border:1px solid #ccc;border-radius:4px;font-size:11px;width:280px" />
                                <div style="display:flex;gap:6px">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('link_{{ $convite->id }}').select(); document.execCommand('copy'); alert('✓ Copiado com sucesso!');" style="padding:4px 8px;font-size:12px">📋 Copiar Link</button>
                                    <a href="{{ route('convites.public.show', $convite->token) }}" target="_blank" class="btn btn-outline-primary btn-sm" style="padding:4px 8px;font-size:12px;text-decoration:none">🔗 Abrir</a>
                                </div>
                            </div>
                        </td>
                        <td>{{ optional($convite->expires_at)->format('d/m/Y H:i') ?: '-' }}</td>
                        <td>
                            @if($convite->used_at)
                                <span class="badge">Usado</span>
                            @elseif(!$convite->active)
                                <span class="badge">Inativo</span>
                            @elseif($convite->expires_at && now()->greaterThan($convite->expires_at))
                                <span class="badge">Expirado</span>
                            @else
                                <span class="badge">Ativo</span>
                            @endif
                        </td>
                        <td>{{ $convite->createdBy?->name ?: '-' }}</td>
                        <td style="white-space:nowrap">
                            <form method="POST" action="{{ route('convites.toggle', $convite) }}" style="display:inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger btn-sm">{{ $convite->active ? 'Desativar' : 'Ativar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('convites.destroy', $convite) }}" style="display:inline-block" onsubmit="return confirm('Remover este convite?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Nenhum convite gerado.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('page_scripts')
<script>
// Sem scripts externos - tudo funciona inline!
</script>
@endsection
