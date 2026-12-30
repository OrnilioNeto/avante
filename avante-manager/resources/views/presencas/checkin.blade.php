@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .checkin-wrap {
        max-width: 640px;
        margin: 12px auto 0;
    }
    .checkin-card {
        border-radius: 22px;
    }
    .checkin-card .card-body {
        padding: 28px;
    }
    .checkin-unidade {
        font-size: 28px;
        font-weight: 900;
        letter-spacing: -.02em;
        line-height: 1.15;
        margin: 8px 0 6px;
        color: #1a221c;
    }
    .checkin-data {
        font-size: 15px;
        font-weight: 700;
        color: #2f6b32;
        margin: 0;
    }
    .checkin-box {
        margin-top: 20px;
        padding: 16px 18px;
        border-radius: 16px;
        border: 1px solid #dde5dc;
        background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
        font-size: 14px;
        line-height: 1.55;
    }
    .checkin-box strong {
        display: block;
        margin-bottom: 4px;
    }
    .checkin-box.is-info {
        background: #eef5ff;
        border-color: #d6e4fb;
        color: #23406a;
    }
    .checkin-box.is-success {
        background: #effaf1;
        border-color: #bfe5c5;
        color: #1f5e2b;
    }
    .checkin-box.is-error {
        background: #fff1f3;
        border-color: #f2c4cb;
        color: #8d2136;
    }
    .checkin-acoes {
        display: grid;
        gap: 10px;
        margin-top: 22px;
    }
    .checkin-acoes .btn {
        width: 100%;
    }
    .checkin-hint {
        margin-top: 16px;
        color: #5c6b61;
        font-size: 13px;
        line-height: 1.5;
        text-align: center;
    }
</style>
@endsection

@section('content')
@inject('presencaService', 'App\Support\PresencaService')

<div class="checkin-wrap">
    <div class="card checkin-card">
        <div class="card-body">
            <span class="page-eyebrow">
                {{ $tipo === 'unidade' ? 'Presença via QR fixo da unidade' : 'Confirmação de presença' }}
            </span>
            <div class="checkin-unidade">{{ $unidade_nome }}</div>
            <p class="checkin-data">
                {{ $data_label }}@if(!empty($horario_label)) • {{ $horario_label }}@endif
            </p>

            @if($staff)
                <div class="checkin-box is-info">
                    <strong>Este QR Code é para os alunos confirmarem presença.</strong>
                    @if($tipo === 'unidade')
                        Este é o QR Code fixo da unidade. Cada aluno entra com a própria conta e confirma a presença,
                        que cai automaticamente na lista de hoje.
                    @else
                        Entre com a conta de aluno para confirmar. Se você é professor, acompanhe os check-ins pela lista de presença.
                    @endif
                </div>

                <div class="checkin-acoes">
                    @if($podeGerenciar)
                        @if($tipo === 'unidade')
                            <a href="{{ route('presencas.unidade.qr', $filial) }}" class="btn btn-primary btn-lg">Abrir pôster / Imprimir QR</a>
                            <a href="{{ route('presencas.index') }}" class="btn btn-secondary">Ver listas de presença</a>
                        @else
                            <a href="{{ route('presencas.show', $lista) }}" class="btn btn-primary btn-lg">Abrir lista de presença</a>
                            <a href="{{ route('presencas.unidade.qr', $lista->filial) }}" class="btn btn-secondary">Abrir pôster / Imprimir QR</a>
                        @endif
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir para o painel</a>
                    @endif
                </div>
                <p class="checkin-hint">Para testar como aluno, saia e entre com o CPF e a senha de um aluno.</p>
            @else
                @if($erro)
                    <div class="checkin-box is-error">
                        <strong>Não foi possível confirmar a presença</strong>
                        {{ $erro }}
                    </div>
                    <div class="checkin-acoes">
                        @if($aluno)
                            <a href="{{ route('alunos.show', $aluno) }}#presencas" class="btn btn-primary btn-lg">Ir para minha página</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir para o painel</a>
                        @endif
                    </div>
                @elseif($existente)
                    <div class="checkin-box is-success">
                        <strong>✅ Presença já confirmada!</strong>
                        @if($aluno)
                            {{ $aluno->nome }}, sua presença nesta lista foi confirmada às
                            {{ $presencaService->formatarHoraLocal($existente->registrado_em) }}.
                        @endif
                    </div>
                    <div class="checkin-acoes">
                        <a href="{{ route('alunos.show', $aluno) }}#presencas" class="btn btn-primary btn-lg">Ver minha presença</a>
                    </div>
                @else
                    @if($aluno)
                        <div class="checkin-box">
                            <strong>Olá, {{ $aluno->nome }}!</strong>
                            Sua unidade de cadastro é <strong style="display:inline">{{ $aluno->filial?->nome ?: 'não informada' }}</strong>.
                            @if($tipo === 'unidade')
                                Confirme abaixo para registrar sua presença na lista de hoje da unidade {{ $unidade_nome }}.
                            @else
                                Confirme abaixo para registrar sua presença nesta lista.
                            @endif
                        </div>

                        @if($cruzada)
                            <div class="checkin-box is-info">
                                <strong>Você está treinando em outra unidade</strong>
                                Sua presença será registrada na lista da unidade <strong style="display:inline">{{ $unidade_nome }}</strong>
                                e também na sua lista da unidade <strong style="display:inline">{{ $aluno->filial?->nome }}</strong>,
                                com a observação de que neste dia você treinou na unidade {{ $unidade_nome }}.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('presencas.qr.confirmar', ['token' => $token]) }}" class="checkin-acoes">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg">Confirmar presença</button>
                            <a href="{{ route('alunos.show', $aluno) }}" class="btn btn-secondary">Agora não, voltar para minha página</a>
                        </form>
                        <p class="checkin-hint">Sua página do aluno mostra a confirmação e é atualizada automaticamente.</p>
                    @endif
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
