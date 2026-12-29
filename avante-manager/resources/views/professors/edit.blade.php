@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <span class="page-eyebrow">Cadastros</span>
        <h1 class="page-title">Editar Professor</h1>
        <p class="page-subtitle">Atualize os dados do professor, foto de perfil, graduação e filial principal.</p>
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

<form method="POST" action="{{ route('professors.update', $professor) }}" enctype="multipart/form-data" class="form-card">
    @csrf
    @method('PUT')

    <div style="grid-column:1/-1;display:flex;align-items:center;gap:14px;padding:14px;border:1px solid #e3e7e3;border-radius:14px;background:#f8faf7">
        <div style="width:72px;height:72px;border-radius:50%;overflow:hidden;background:#edf2ee;border:1px solid #dbe4db;display:flex;align-items:center;justify-content:center">
            @if($professor->profile_photo)
                <img src="{{ asset('storage/' . $professor->profile_photo) }}" alt="Foto atual" style="width:100%;height:100%;object-fit:cover">
            @else
                <span style="font-weight:800;color:#5c6b61">{{ strtoupper(mb_substr($professor->name, 0, 1)) }}</span>
            @endif
        </div>
        <div style="flex:1">
            <label>Foto de Perfil</label>
            <input type="file" name="profile_photo" accept="image/*" style="width:100%" />
            <small style="display:block;margin-top:6px;color:#5c6b61">Envie uma nova imagem para substituir a foto atual.</small>
        </div>
    </div>

    <div>
        <label>Nome</label>
        <input type="text" name="name" value="{{ old('name', $professor->name) }}" required style="width:100%" />
    </div>

    <div>
        <label>CPF</label>
        <div style="width:100%;padding:13px 14px;border-radius:14px;border:1px solid #d7e1d6;background:#f4f7f3;color:#5c6b61">
            {{ $professor->cpf ?: '-' }}
        </div>
        <small style="display:block;margin-top:6px;color:#5c6b61">O CPF fica bloqueado após o cadastro e não pode ser alterado.</small>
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
        <select name="faixa" required style="width:100%">
            @include('partials.faixa-options', ['selected' => old('faixa', $professor->faixa)])
        </select>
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

    <div class="form-actions">
        <a href="{{ route('professors.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Atualizar Professor</button>
    </div>
</form>
@endsection
