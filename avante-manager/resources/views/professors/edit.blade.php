@extends('layouts.app')

@section('content')
<h1>Editar Professor</h1>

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

<form method="POST" action="{{ route('professors.update', $professor) }}" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08)">
    @csrf
    @method('PUT')

    <div>
        <label>Nome</label>
        <input type="text" name="name" value="{{ old('name', $professor->name) }}" required style="width:100%" />
    </div>

    <div>
        <label>CPF</label>
        <input type="text" name="cpf" value="{{ old('cpf', $professor->cpf) }}" required style="width:100%" />
    </div>

    <div>
        <label>Data de Nascimento</label>
        <input type="date" name="data_nascimento" value="{{ old('data_nascimento', optional($professor->data_nascimento)->format('Y-m-d')) }}" required style="width:100%" />
    </div>

    <div>
        <label>Telefone</label>
        <input type="text" name="telefone" value="{{ old('telefone', $professor->telefone) }}" required style="width:100%" />
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $professor->email) }}" required style="width:100%" />
    </div>

    <div>
        <label>Faixa</label>
        <input type="text" name="faixa" value="{{ old('faixa', $professor->faixa) }}" required style="width:100%" />
    </div>

    <div>
        <label>Grau</label>
        <input type="number" min="0" max="20" name="grau" value="{{ old('grau', $professor->grau) }}" required style="width:100%" />
    </div>

    <div>
        <label>Filial Principal (opcional)</label>
        <select name="filial_id" style="width:100%">
            <option value="">Sem filial</option>
            @foreach($filials as $filial)
                <option value="{{ $filial->id }}" @selected(old('filial_id', $professor->filial_id) == $filial->id)>{{ $filial->nome }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Senha (deixe em branco para não alterar)</label>
        <input type="password" name="password" style="width:100%" />
    </div>

    <div>
        <label>Confirmar Senha</label>
        <input type="password" name="password_confirmation" style="width:100%" />
    </div>

    <div style="grid-column:1/-1;display:flex;gap:10px;justify-content:flex-end">
        <a href="{{ route('professors.index') }}" style="padding:10px 14px;background:#777;color:#fff;text-decoration:none;border-radius:4px">Cancelar</a>
        <button type="submit">Atualizar Professor</button>
    </div>
</form>
@endsection
