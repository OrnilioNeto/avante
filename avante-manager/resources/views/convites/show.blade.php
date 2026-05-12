@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .convite-public-page{max-width:1480px;margin:0 auto;padding:0 8px 24px}
    .convite-public-grid{display:grid;grid-template-columns:1fr 1.05fr;gap:22px;align-items:start}
    .convite-public-card{border-radius:20px;overflow:hidden}
    .convite-public-card .card-header{padding:18px 22px;font-size:18px;font-weight:800}
    .convite-public-card .card-body{padding:22px}
    .convite-public-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
    .convite-public-form .form-label{font-weight:700;margin-bottom:8px;display:block}
    .convite-public-form .form-control{min-height:48px;padding:12px 14px;font-size:15px;border-radius:14px;width:100%}
    .convite-public-form .field-12{grid-column:1/-1}
    .convite-public-form .btn{min-height:50px;padding:12px 18px;font-weight:800;border-radius:14px}
    .chip-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px}
    .chip{padding:10px 12px;border-radius:999px;background:#f4f7f3;border:1px solid #dce6db;font-size:14px}
    .chip input{transform:translateY(1px)}
    @media (max-width: 1100px){
        .convite-public-grid{grid-template-columns:1fr}
    }
    @media (max-width: 768px){
        .convite-public-page{padding:0}
        .convite-public-card .card-body{padding:16px}
        .convite-public-form{grid-template-columns:1fr}
    }
</style>
@endsection

@section('content')
<div class="dashboard-shell convite-public-page">
    <section class="dashboard-hero" style="border-radius:20px;padding:24px 22px;margin-bottom:20px">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Convite</span>
                <h1>Cadastro via convite</h1>
                <p>Preencha os dados e conclua seu cadastro vinculando ao convite recebido.</p>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Validade</span>
                    <span class="hero-stat__value">{{ optional($convite?->expires_at)->format('d/m/Y H:i') ?: '-' }}</span>
                    <span class="hero-stat__hint">Status do link</span>
                </div>
            </div>
        </div>
    </section>

    <div class="convite-public-grid">
        <div class="card convite-public-card">
            <div class="card-header">Convite para cadastro</div>
            <div class="card-body">
                <h1 style="margin-bottom:12px">Cadastro de Aluno</h1>
                @if($convite && $convite->filial)
                    <p style="color:#5c6b61;margin-bottom:12px;line-height:1.6">
                        Filial responsável: <strong>{{ $convite->filial->nome }}</strong>
                        @if($convite->createdBy)
                            &nbsp;—&nbsp;Professor responsável: <strong>{{ $convite->createdBy->name }}</strong>
                        @endif
                    </p>
                @endif
                @if($invalidReason)
                    <div class="alert" style="margin-top:18px">{{ $invalidReason }}</div>
                @else
                    <div class="alert" style="margin-top:18px">Preencha seus dados para concluir o cadastro. O link permite múltiplos cadastros até expirar ou ser desativado.</div>
                @endif
            </div>
        </div>

        <div class="card convite-public-card">
            <div class="card-header">Dados do aluno</div>
            <div class="card-body">
                @if(!$invalidReason)
                    <form method="POST" action="{{ route('convites.public.store', $convite->token) }}" class="convite-public-form">
                        @csrf
                        <div>
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Data Nascimento</label>
                            <input type="date" name="data_nascimento" class="form-control" value="{{ old('data_nascimento') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Telefone</label>
                            <input type="text" name="telefone" class="form-control" value="{{ old('telefone') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div>
                            <label class="form-label">CPF</label>
                            <input type="text" name="cpf" class="form-control" value="{{ old('cpf') }}">
                        </div>
                        <div>
                            <label class="form-label">Senha</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Confirmar Senha</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <div class="field-12">
                            <label class="form-label">Modalidades</label>
                            <div class="chip-row">
                                @forelse($modalidades as $modalidade)
                                    <label class="chip" style="cursor:pointer">
                                        <input type="checkbox" name="modalidades[]" value="{{ $modalidade->nome }}" style="margin-right:8px" {{ in_array($modalidade->nome, old('modalidades', [])) ? 'checked' : '' }}>
                                        {{ $modalidade->nome }}
                                    </label>
                                @empty
                                    <span class="text-muted">Nenhuma modalidade cadastrada.</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="field-12">
                            <label class="form-label" style="display:flex;align-items:center;gap:8px">
                                <input type="checkbox" name="tem_responsavel" value="1" {{ old('tem_responsavel') ? 'checked' : '' }}>
                                Possui responsável?
                            </label>
                        </div>
                        <div>
                            <label class="form-label">Nome do responsável</label>
                            <input type="text" name="responsavel_nome" class="form-control" value="{{ old('responsavel_nome') }}">
                        </div>
                        <div>
                            <label class="form-label">CPF do responsável</label>
                            <input type="text" name="responsavel_cpf" class="form-control" value="{{ old('responsavel_cpf') }}">
                        </div>
                        <div>
                            <label class="form-label">Telefone do responsável</label>
                            <input type="text" name="responsavel_telefone" class="form-control" value="{{ old('responsavel_telefone') }}">
                        </div>
                        <div>
                            <label class="form-label">Observação</label>
                            <input type="text" class="form-control" value="Cadastro online via convite" disabled>
                        </div>
                        <div class="field-12">
                            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:6px">Concluir cadastro</button>
                        </div>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;display:inline-block;text-align:center">Ir para login</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
