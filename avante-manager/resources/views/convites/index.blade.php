@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .convites-page{max-width:1440px;margin:0 auto;padding:0 8px 24px}
    .convites-card{border-radius:20px;overflow:hidden}
    .convites-card .card-header{padding:18px 22px;font-size:18px;font-weight:800}
    .convites-card .card-body{padding:22px}
    .convites-intro{font-size:16px;line-height:1.6;max-width:980px}
    .convites-form{
        display:grid;
        grid-template-columns:minmax(280px,1.4fr) minmax(180px,.8fr) minmax(180px,.8fr) auto;
        gap:16px;
        align-items:end;
    }
    .convites-form .form-label{font-weight:700;margin-bottom:8px;display:block}
    .convites-form .form-select,
    .convites-form .form-control{
        min-height:48px;
        padding:12px 14px;
        font-size:15px;
        border-radius:14px;
    }
    .convites-form .btn{min-height:48px;padding:12px 18px;font-weight:800;border-radius:14px}
    .convites-table{min-width:1200px}
    .convites-link-input{width:min(100%,520px) !important;padding:12px 14px !important;border-radius:14px !important;font-size:14px !important}
    .convites-actions{display:flex;gap:10px;flex-wrap:wrap}
    @media (max-width: 1200px){
        .convites-form{grid-template-columns:1fr 1fr}
    }
    @media (max-width: 768px){
        .convites-page{padding:0}
        .convites-card .card-body{padding:16px}
        .convites-form{grid-template-columns:1fr}
        .convites-table{min-width:900px}
    }
</style>
@endsection

@section('content')
<div class="dashboard-shell convites-page">
    <section class="dashboard-hero" style="border-radius:20px;padding:24px 22px">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Convites</span>
                <h1>Convites de Cadastro</h1>
                <p>Gere links públicos para cadastro de alunos e gerencie a validade e status.</p>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Links</span>
                    <span class="hero-stat__value">{{ $convites->count() }}</span>
                    <span class="hero-stat__hint">Gerados recentemente</span>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert" style="margin-bottom:18px">{{ session('success') }}</div>
    @endif

    <div class="card mb-4 convites-card">
    <div class="card-header">Gerar novo convite</div>
    <div class="card-body">
        <div class="alert convites-intro" style="margin-bottom:16px">Gere um link público para cadastro de aluno. O link pode expirar por horas e também pode ser desativado manualmente.</div>
        <form method="POST" action="{{ route('convites.store') }}" class="convites-form">
            @csrf
            @if(auth()->user()->isAdmin())
                <div>
                    <label class="form-label">Filial</label>
                    @if($filiais->count() > 0)
                        <select name="filial_id" class="form-select">
                            <option value="">Sem filial vinculada</option>
                            @foreach($filiais as $filial)
                                <option value="{{ $filial->id }}">{{ $filial->nome }}</option>
                            @endforeach
                        </select>
                    @else
                        <div class="alert" style="margin-bottom:0">Nenhuma filial cadastrada. O convite será gerado sem filial vinculada.</div>
                    @endif
                </div>
            @endif
            <div>
                <label class="form-label">Validade em horas</label>
                <input type="number" name="expires_in_hours" class="form-control" min="1" max="720" value="24" required>
            </div>
            <div>
                <label class="form-label">Link ativo</label>
                <div class="form-check" style="padding-top:12px;padding-left:1.6rem">
                    <input class="form-check-input" type="checkbox" name="active" value="1" checked>
                    <label class="form-check-label">Sim</label>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="width:100%">Gerar link</button>
            </div>
        </form>
    </div>
</div>

<div class="card convites-card">
    <div class="card-header">Links gerados</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 convites-table">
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
                                <input type="text" id="link_{{ $convite->id }}" value="{{ url(route('convites.public.show', $convite->token)) }}" readonly class="convites-link-input" />
                                <div class="convites-actions">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('link_{{ $convite->id }}').select(); document.execCommand('copy'); alert('✓ Copiado com sucesso!');" style="padding:8px 12px;font-size:13px">📋 Copiar Link</button>
                                    <a href="{{ route('convites.public.show', $convite->token) }}" target="_blank" class="btn btn-outline-primary btn-sm" style="padding:8px 12px;font-size:13px;text-decoration:none">🔗 Abrir</a>
                                </div>
                            </div>
                        </td>
                        <td>{{ optional($convite->expires_at)->format('d/m/Y H:i') ?: '-' }}</td>
                        <td>
                            @if(!$convite->active)
                                <span class="badge badge-neutral">Inativo</span>
                            @elseif($convite->expires_at && now()->greaterThan($convite->expires_at))
                                <span class="badge badge-danger">Expirado</span>
                            @else
                                <span class="badge badge-success">Ativo</span>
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
</div>
@endsection

@section('page_scripts')
<script>
// Sem scripts externos - tudo funciona inline!
</script>
@endsection
