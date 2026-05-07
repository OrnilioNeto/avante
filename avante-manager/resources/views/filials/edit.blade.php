@extends('layouts.app')

@section('content')
<h1>Editar Academia</h1>

@if($errors->any())
<div style="background:#ffebee;border-left:4px solid #c62828;padding:12px;margin-bottom:16px">
    <strong>Corrija os erros:</strong>
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@php
    $responsaveis = old('professores_responsaveis', $filial->professoresResponsaveis->pluck('id')->toArray());
@endphp

<form method="POST" action="{{ route('filials.update', $filial) }}" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08)">
    @csrf
    @method('PUT')

    <div>
        <label>Nome</label>
        <input type="text" name="nome" value="{{ old('nome', $filial->nome) }}" required style="width:100%" />
    </div>

    <div style="display:flex;align-items:center;gap:8px;padding-top:20px">
        <input type="checkbox" name="is_filial" value="1" {{ old('is_filial', $filial->is_filial) ? 'checked' : '' }} />
        <label>É filial?</label>
    </div>

    <div>
        <label>Rua</label>
        <input type="text" name="rua" value="{{ old('rua', $filial->rua) }}" style="width:100%" />
    </div>

    <div>
        <label>Número</label>
        <input type="text" name="numero" value="{{ old('numero', $filial->numero) }}" style="width:100%" />
    </div>

    <div>
        <label>Bairro</label>
        <input type="text" name="bairro" value="{{ old('bairro', $filial->bairro) }}" style="width:100%" />
    </div>

    <div>
        <label>Cidade</label>
        <input type="text" name="cidade" value="{{ old('cidade', $filial->cidade) }}" style="width:100%" />
    </div>

    <div>
        <label>CEP</label>
        <input type="text" name="cep" value="{{ old('cep', $filial->cep) }}" style="width:100%" />
    </div>

    <div>
        <label>Telefone</label>
        <input type="text" name="telefone" value="{{ old('telefone', $filial->telefone) }}" style="width:100%" />
    </div>

    <div style="grid-column:1/-1">
        <label>Professores Responsáveis</label>
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:6px">
            @foreach($professores as $professor)
                <label style="display:flex;align-items:center;gap:6px;background:#f5f5f5;padding:6px 10px;border-radius:6px">
                    <input type="checkbox" name="professores_responsaveis[]" value="{{ $professor->id }}" {{ in_array($professor->id, $responsaveis) ? 'checked' : '' }} />
                    <span>{{ $professor->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label>Status</label>
        <select name="status" required style="width:100%">
            <option value="ativo" @selected(old('status', $filial->status) === 'ativo')>Ativo</option>
            <option value="inativo" @selected(old('status', $filial->status) === 'inativo')>Inativo</option>
        </select>
    </div>

    <div style="grid-column:1/-1;display:flex;gap:10px;justify-content:flex-end">
        <a href="{{ route('filials.index') }}" style="padding:10px 14px;background:#777;color:#fff;text-decoration:none;border-radius:4px">Cancelar</a>
        <button type="submit">Atualizar Academia</button>
    </div>
</form>
@endsection
