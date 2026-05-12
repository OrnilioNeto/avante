@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
@endsection

@section('content')
<div class="dashboard-shell">
    <section class="dashboard-hero" style="border-radius:12px;padding:18px">
        <div class="dashboard-hero__grid">
            <div>
                <span class="dashboard-hero__eyebrow">Alunos</span>
                <h1>Editar: {{ $aluno->nome }}</h1>
                <p>Atualize os dados do aluno e registre mudanças de faixa ou status.</p>
                <div class="dashboard-actions">
                    <a href="{{ route('alunos.show', $aluno) }}" class="secondary">Ver perfil</a>
                    <a href="{{ route('alunos.index') }}" class="secondary">Voltar</a>
                </div>
            </div>
            <div class="dashboard-hero__meta">
                <div class="hero-stat">
                    <span class="hero-stat__label">Status</span>
                    <span class="hero-stat__value">{{ $aluno->status }}</span>
                    <span class="hero-stat__hint">Edição do registro</span>
                </div>
            </div>
        </div>
    </section>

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

<form method="POST" action="{{ route('alunos.update', $aluno) }}" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08)">
    @csrf
    @method('PUT')

    <div>
        <label>Nome</label>
        <input type="text" name="nome" value="{{ old('nome', $aluno->nome) }}" required style="width:100%" />
    </div>

    <div>
        <label>Data Nascimento</label>
        <input type="date" name="data_nascimento" value="{{ old('data_nascimento', optional($aluno->data_nascimento)->format('Y-m-d')) }}" required style="width:100%" />
    </div>

    <div>
        <label>Telefone</label>
        <input type="text" name="telefone" value="{{ old('telefone', $aluno->telefone) }}" required style="width:100%" />
    </div>

    <div>
        <label>E-mail</label>
        <input type="email" name="email" value="{{ old('email', $aluno->email) }}" required style="width:100%" />
    </div>

    <div>
        <label>CPF</label>
        <div style="width:100%;padding:13px 14px;border-radius:14px;border:1px solid #d7e1d6;background:#f4f7f3;color:#5c6b61">
            {{ $aluno->cpf ?: '-' }}
        </div>
        <small style="display:block;margin-top:6px;color:#5c6b61">O CPF fica bloqueado após o cadastro e não pode ser alterado.</small>
    </div>

    <div>
        <label>Data de Início dos Treinos</label>
        <input type="date" name="data_inicio" value="{{ old('data_inicio', optional($aluno->data_inicio)->format('Y-m-d')) }}" required style="width:100%" />
    </div>

    <div>
        <label>Horário de Treino</label>
        <select name="horario_treino_id" required style="width:100%">
            <option value="">Selecione...</option>
            @foreach($horarios as $horario)
                <option value="{{ $horario->id }}" @selected(old('horario_treino_id', $aluno->horario_treino_id) == $horario->id)>{{ $horario->descricao }}</option>
            @endforeach
        </select>
    </div>

    @php
        $modalidadesSelecionadas = old('modalidades', $aluno->modalidades ?? []);
    @endphp
    <div style="grid-column:1/-1">
        <label>Modalidades</label>
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:6px">
            @foreach($modalidades as $modalidade)
                <label style="display:flex;align-items:center;gap:6px;background:#f5f5f5;padding:6px 10px;border-radius:6px">
                    <input type="checkbox" name="modalidades[]" value="{{ $modalidade->nome }}" {{ in_array($modalidade->nome, $modalidadesSelecionadas) ? 'checked' : '' }} />
                    <span>{{ $modalidade->nome }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label>Faixa</label>
        <input type="text" name="faixa" value="{{ old('faixa', $aluno->faixa) }}" required style="width:100%" />
    </div>

    <div>
        <label>Grau</label>
        <input type="number" name="grau" min="0" max="20" value="{{ old('grau', $aluno->grau) }}" required style="width:100%" />
    </div>

    <div>
        <label>Dia da Mensalidade</label>
        <input type="number" name="dia_mensalidade" min="1" max="31" value="{{ old('dia_mensalidade', $aluno->dia_mensalidade ?? 1) }}" required style="width:100%" />
    </div>

    <div>
        <label>Valor da Mensalidade</label>
        <input type="number" name="valor_mensalidade" step="0.01" min="0" value="{{ old('valor_mensalidade', $aluno->valor_mensalidade ?? '60.00') }}" required style="width:100%" />
    </div>

    <div>
        <label>Data da Última Graduação</label>
        <input type="date" name="data_ultima_graduacao" value="{{ old('data_ultima_graduacao', optional($aluno->data_ultima_graduacao)->format('Y-m-d')) }}" style="width:100%" />
    </div>

    <div>
        <label>Status</label>
        <select name="status" required style="width:100%">
            <option value="ativo" @selected(old('status', $aluno->status) === 'ativo')>Ativo</option>
            <option value="inativo" @selected(old('status', $aluno->status) === 'inativo')>Inativo</option>
            <option value="pausado" @selected(old('status', $aluno->status) === 'pausado')>Pausado</option>
        </select>
    </div>

    @if(auth()->user()->isAdmin())
        <div>
            <label>Filial</label>
            <select name="filial_id" required style="width:100%">
                <option value="">Selecione...</option>
                @foreach($filiais as $filial)
                    <option value="{{ $filial->id }}" @selected(old('filial_id', $aluno->filial_id) == $filial->id)>{{ $filial->nome }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div style="grid-column:1/-1;border-top:1px solid #e0e0e0;padding-top:12px;margin-top:4px">
        <label style="display:flex;align-items:center;gap:8px;font-weight:600">
            <input id="tem_responsavel" type="checkbox" name="tem_responsavel" value="1" {{ old('tem_responsavel', $aluno->tem_responsavel) ? 'checked' : '' }} />
            Possui responsável?
        </label>
    </div>

    <div id="responsavel_campos" style="grid-column:1/-1;display:none;grid-template-columns:1fr 1fr;gap:12px">
        <div>
            <label>Nome do Responsável</label>
            <input type="text" name="responsavel_nome" value="{{ old('responsavel_nome', $aluno->responsavel_nome) }}" style="width:100%" />
        </div>
        <div>
            <label>CPF</label>
            <input type="text" name="responsavel_cpf" value="{{ old('responsavel_cpf', $aluno->responsavel_cpf) }}" style="width:100%" />
        </div>
        <div>
            <label>Telefone</label>
            <input type="text" name="responsavel_telefone" value="{{ old('responsavel_telefone', $aluno->responsavel_telefone) }}" style="width:100%" />
        </div>
        <div>
            <label>Telefone 2</label>
            <input type="text" name="responsavel_telefone2" value="{{ old('responsavel_telefone2', $aluno->responsavel_telefone2) }}" style="width:100%" />
        </div>
    </div>

    <div style="grid-column:1/-1;display:flex;gap:10px;justify-content:flex-end">
        <a href="{{ route('alunos.index') }}" style="padding:10px 14px;background:#777;color:#fff;text-decoration:none;border-radius:4px">Cancelar</a>
        <button type="submit">Atualizar Aluno</button>
    </div>
</form>

</div>

<script>
(function() {
    const checkbox = document.getElementById('tem_responsavel');
    const campos = document.getElementById('responsavel_campos');

    function toggleResponsavel() {
        campos.style.display = checkbox.checked ? 'grid' : 'none';
    }

    checkbox.addEventListener('change', toggleResponsavel);
    toggleResponsavel();
})();
</script>
@endsection
