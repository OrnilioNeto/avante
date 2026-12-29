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
    .convite-public-form .form-control.is-invalid{border-color:#d95361;box-shadow:0 0 0 4px rgba(199,81,91,.10)}
    .convite-public-form .field-12{grid-column:1/-1}
    .convite-public-form .btn{min-height:50px;padding:12px 18px;font-weight:800;border-radius:14px}
    .convite-alert-error{background:#fff1f3;border:1px solid #f2c4cb;color:#8d2136;border-radius:16px;padding:14px 16px;margin-bottom:18px;line-height:1.5}
    .convite-alert-error strong{display:block;margin-bottom:6px}
    .convite-alert-error ul{margin:0;padding-left:18px}
    .convite-alert-error li + li{margin-top:4px}
    .field-error{color:#b33945;font-size:12.5px;font-weight:700;margin-top:6px;line-height:1.35}
    .field-hint{display:block;color:#6a778d;font-size:12px;line-height:1.4;margin-top:5px}
    .req{color:#b33945}
    .chip-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px}
    .chip{padding:10px 12px;border-radius:999px;background:#f4f7f3;border:1px solid #dce6db;font-size:14px}
    .chip input{transform:translateY(1px)}
    .responsavel-fields{display:none;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
    .responsavel-fields.is-visible{display:grid}
    @media (max-width: 1100px){
        .convite-public-grid{grid-template-columns:1fr}
    }
    @media (max-width: 768px){
        .convite-public-page{padding:0}
        .convite-public-card .card-body{padding:16px}
        .convite-public-form{grid-template-columns:1fr}
        .responsavel-fields{grid-template-columns:1fr}
    }
</style>
@endsection

@section('content')
@php
    $mostrarResponsavel = old('tem_responsavel') || $errors->has('responsavel_nome') || $errors->has('responsavel_cpf');
@endphp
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
                    <div class="alert alert-danger" style="margin-top:18px">{{ $invalidReason }}</div>
                @else
                    <div class="alert" style="margin-top:18px">Preencha seus dados para concluir o cadastro. O link permite múltiplos cadastros até expirar ou ser desativado.</div>
                @endif
            </div>
        </div>

        <div class="card convite-public-card">
            <div class="card-header">Dados do aluno</div>
            <div class="card-body">
                @if(!$invalidReason)
                    @if($errors->any())
                        <div class="convite-alert-error" role="alert">
                            <strong>Não foi possível concluir o cadastro:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('convites.public.store', $convite->token) }}" class="convite-public-form">
                        @csrf
                        <div>
                            <label class="form-label">Nome <span class="req">*</span></label>
                            <input type="text" name="nome" class="@class(['form-control', 'is-invalid' => $errors->has('nome')])" value="{{ old('nome') }}" required maxlength="255">
                            @error('nome')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Data Nascimento <span class="req">*</span></label>
                            <input type="date" name="data_nascimento" class="@class(['form-control', 'is-invalid' => $errors->has('data_nascimento')])" value="{{ old('data_nascimento') }}" required>
                            @error('data_nascimento')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Telefone <span class="req">*</span></label>
                            <input type="text" name="telefone" class="@class(['form-control', 'is-invalid' => $errors->has('telefone')])" value="{{ old('telefone') }}" required maxlength="50">
                            @error('telefone')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Email <span class="req">*</span></label>
                            <input type="email" name="email" class="@class(['form-control', 'is-invalid' => $errors->has('email')])" value="{{ old('email') }}" required maxlength="255">
                            @error('email')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">CPF do aluno</label>
                            <input type="text" name="cpf" class="@class(['form-control', 'is-invalid' => $errors->has('cpf')])" value="{{ old('cpf') }}" maxlength="20" placeholder="000.000.000-00">
                            <span class="field-hint">Informe o CPF do aluno ou o CPF do responsável (obrigatório um dos dois).</span>
                            @error('cpf')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Senha <span class="req">*</span></label>
                            <input type="password" name="password" class="@class(['form-control', 'is-invalid' => $errors->has('password')])" required minlength="6" autocomplete="new-password">
                            <span class="field-hint">Mínimo de 6 caracteres.</span>
                            @error('password')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Confirmar Senha <span class="req">*</span></label>
                            <input type="password" name="password_confirmation" class="@class(['form-control', 'is-invalid' => $errors->has('password_confirmation') || $errors->has('password')])" required minlength="6" autocomplete="new-password">
                            @error('password_confirmation')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field-12">
                            <label class="form-label">Modalidades <span class="req">*</span></label>
                            <div class="chip-row">
                                @forelse($modalidades as $modalidade)
                                    <label class="chip" style="cursor:pointer">
                                        <input type="checkbox" name="modalidades[]" value="{{ $modalidade->nome }}" style="margin-right:8px" {{ in_array($modalidade->nome, old('modalidades', [])) ? 'checked' : '' }}>
                                        {{ $modalidade->nome }}
                                    </label>
                                @empty
                                    <div class="field-error">Nenhuma modalidade disponível no momento. Peça ao professor ou administrador para cadastrar uma modalidade.</div>
                                @endforelse
                            </div>
                            @error('modalidades')<div class="field-error">{{ $message }}</div>@enderror
                            @error('modalidades.*')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field-12">
                            <label class="form-label" style="display:flex;align-items:center;gap:8px">
                                <input id="tem_responsavel" type="checkbox" name="tem_responsavel" value="1" {{ $mostrarResponsavel ? 'checked' : '' }}>
                                Possui responsável?
                            </label>
                            <span class="field-hint">Marque se o aluno for menor de idade ou não possuir CPF próprio.</span>
                        </div>
                        <div class="field-12 responsavel-fields {{ $mostrarResponsavel ? 'is-visible' : '' }}" id="responsavelFields">
                            <div>
                                <label class="form-label">Nome do responsável</label>
                                <input type="text" name="responsavel_nome" class="@class(['form-control', 'is-invalid' => $errors->has('responsavel_nome')])" value="{{ old('responsavel_nome') }}" maxlength="255">
                                @error('responsavel_nome')<div class="field-error">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="form-label">CPF do responsável</label>
                                <input type="text" name="responsavel_cpf" class="@class(['form-control', 'is-invalid' => $errors->has('responsavel_cpf')])" value="{{ old('responsavel_cpf') }}" maxlength="20" placeholder="000.000.000-00">
                                @error('responsavel_cpf')<div class="field-error">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="form-label">Telefone do responsável</label>
                                <input type="text" name="responsavel_telefone" class="@class(['form-control', 'is-invalid' => $errors->has('responsavel_telefone')])" value="{{ old('responsavel_telefone') }}" maxlength="50">
                                @error('responsavel_telefone')<div class="field-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="field-12" style="display:flex;justify-content:flex-end">
                            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:6px">Concluir cadastro</button>
                        </div>
                    </form>
                    <script>
                    (function () {
                        var checkbox = document.getElementById('tem_responsavel');
                        var fields = document.getElementById('responsavelFields');
                        if (!checkbox || !fields) return;
                        function toggle() {
                            var visible = checkbox.checked;
                            fields.classList.toggle('is-visible', visible);
                            var requiredFields = ['responsavel_nome', 'responsavel_cpf'];
                            requiredFields.forEach(function (name) {
                                var input = fields.querySelector('input[name="' + name + '"]');
                                if (input) input.required = visible;
                            });
                        }
                        checkbox.addEventListener('change', toggle);
                        toggle();
                    })();
                    </script>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;display:inline-block;text-align:center">Ir para login</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
