@extends('layouts.app')

@section('page_styles')
<style>
    .form-stack{display:grid;gap:14px}
    .form-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:14px}
    .field-12{grid-column:1/-1}
    .field-6{grid-column:span 6}
    .chip-row{display:flex;flex-wrap:wrap;gap:10px}
    .chip{display:inline-flex;align-items:center;padding:9px 12px;border-radius:999px;background:#f3f7ff;border:1px solid #dce5f6;color:#2a3950;font-size:13px;font-weight:600}
    .form-check{display:flex;align-items:center;gap:8px}
    .form-check-input{width:16px;height:16px}
    .form-check-label{font-weight:600;color:#243122}
    @media (max-width: 980px){
        .field-6{grid-column:1/-1}
        .card{margin-bottom:16px}
    }
</style>
@endsection

@section('content')
<div style="max-width:920px;margin:0 auto;display:grid;grid-template-columns:1fr 1.1fr;gap:20px;align-items:start">
    <div class="card">
        <div class="card-header">Convite para cadastro</div>
        <div class="card-body">
            <h1 style="margin-bottom:12px">Cadastro de Aluno</h1>
            @if($convite && $convite->filial)
                <p style="color:#5c6b61;margin-bottom:12px">
                    Filial responsável: <strong>{{ $convite->filial->nome }}</strong>
                    @if($convite->createdBy)
                        &nbsp;—&nbsp;Professor responsável: <strong>{{ $convite->createdBy->name }}</strong>
                    @endif
                </p>
            @endif
            @if($invalidReason)
                <div class="alert" style="margin-top:18px">{{ $invalidReason }}</div>
            @else
                <div class="alert" style="margin-top:18px">Preencha seus dados para concluir o cadastro. O link é válido apenas uma vez e pode expirar.</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">Dados do aluno</div>
        <div class="card-body">
            @if(!$invalidReason)
                <form method="POST" action="{{ route('convites.public.store', $convite->token) }}" class="form-stack">
                    @csrf
                    <div class="form-grid">
                        <div class="field-6">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required>
                        </div>
                        <div class="field-6">
                            <label class="form-label">Data Nascimento</label>
                            <input type="date" name="data_nascimento" class="form-control" value="{{ old('data_nascimento') }}" required>
                        </div>
                        <div class="field-6">
                            <label class="form-label">Telefone</label>
                            <input type="text" name="telefone" class="form-control" value="{{ old('telefone') }}" required>
                        </div>
                        <div class="field-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="field-6">
                            <label class="form-label">CPF</label>
                            <input type="text" name="cpf" class="form-control" value="{{ old('cpf') }}">
                        </div>
                        <div class="field-6">
                            <label class="form-label">Senha</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="field-6">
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
                            <label class="form-label">
                                <input type="checkbox" name="tem_responsavel" value="1" {{ old('tem_responsavel') ? 'checked' : '' }}>
                                Possui responsável?
                            </label>
                        </div>
                        <div class="field-6">
                            <label class="form-label">Nome do responsável</label>
                            <input type="text" name="responsavel_nome" class="form-control" value="{{ old('responsavel_nome') }}">
                        </div>
                        <div class="field-6">
                            <label class="form-label">CPF</label>
                            <input type="text" name="responsavel_cpf" class="form-control" value="{{ old('responsavel_cpf') }}">
                        </div>
                        <div class="field-6">
                            <label class="form-label">Telefone do responsável</label>
                            <input type="text" name="responsavel_telefone" class="form-control" value="{{ old('responsavel_telefone') }}">
                        </div>
                        <div class="field-6">
                            <label class="form-label">Observação</label>
                            <input type="text" class="form-control" value="Cadastro online via convite" disabled>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;margin-top:12px">Concluir cadastro</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;display:inline-block;text-align:center">Ir para login</a>
            @endif
        </div>
    </div>
</div>
@endsection
