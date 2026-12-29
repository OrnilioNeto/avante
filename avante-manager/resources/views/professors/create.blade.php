@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <span class="page-eyebrow">Cadastros</span>
        <h1 class="page-title">Novo Professor</h1>
        <p class="page-subtitle">Cadastre um professor com dados de acesso, contato, graduação e filial principal.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('professors.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <strong>Corrija os erros:</strong>
    <ul style="margin:6px 0 0 18px">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('professors.store') }}" enctype="multipart/form-data" class="form-card">
    @csrf

    <div>
        <label>Nome</label>
        <input type="text" name="name" value="{{ old('name') }}" required style="width:100%" />
    </div>

    <div>
        <label>CPF</label>
        <input type="text" name="cpf" value="{{ old('cpf') }}" required style="width:100%" />
    </div>

    <div>
        <label>Data de Nascimento</label>
        <input type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" required style="width:100%" />
    </div>

    <div>
        <label>Telefone</label>
        <input type="text" name="telefone" value="{{ old('telefone') }}" required style="width:100%" />
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required style="width:100%" />
    </div>

    <div>
        <label>Foto de Perfil</label>
        <input type="file" name="profile_photo" accept="image/*" style="width:100%" />
    </div>

    <div>
        <label>Faixa</label>
        <select name="faixa" required style="width:100%">
            @include('partials.faixa-options', ['selected' => old('faixa', 'branca')])
        </select>
    </div>

    <div>
        <label>Grau</label>
        <input type="number" min="0" max="20" name="grau" value="{{ old('grau', 0) }}" required style="width:100%" />
    </div>

    <div>
        <label>Filial Principal (opcional)</label>
        <select name="filial_id" style="width:100%">
            <option value="">Sem filial</option>
            @foreach($filials as $filial)
                <option value="{{ $filial->id }}" @selected(old('filial_id') == $filial->id)>{{ $filial->nome }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Senha</label>
        <input type="password" name="password" required style="width:100%" />
    </div>

    <div>
        <label>Confirmar Senha</label>
        <input type="password" name="password_confirmation" required style="width:100%" />
    </div>

    <div class="form-actions">
        <a href="{{ route('professors.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Salvar Professor</button>
    </div>
</form>
@endsection
