@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .qr-palco {
        display: grid;
        gap: 18px;
    }
    .qr-palco:fullscreen {
        background: linear-gradient(135deg, #0f1511 0%, #1f2d23 55%, #6f1a36 100%);
        padding: 32px;
        overflow: auto;
        align-content: center;
    }
    .qr-topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .qr-topo h1 {
        margin: 0;
        font-size: clamp(22px, 2.6vw, 34px);
    }
    .qr-topo small {
        display: block;
        color: var(--muted);
        font-size: 14px;
        margin-top: 4px;
    }
    .qr-palco:fullscreen .qr-topo h1,
    .qr-palco:fullscreen .qr-topo small {
        color: #fff;
    }
    .qr-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, .8fr);
        gap: 20px;
        align-items: stretch;
    }
    .qr-card {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #dde5dc;
        box-shadow: var(--shadow);
        padding: 30px 26px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 14px;
    }
    .qr-card__unidade {
        font-size: clamp(24px, 3.2vw, 42px);
        font-weight: 900;
        letter-spacing: -.02em;
        line-height: 1.1;
        color: #1a221c;
    }
    .qr-card img {
        width: 100%;
        max-width: 480px;
        height: auto;
        display: block;
        background: #fff;
        padding: 8px;
        border: 1px solid #e3ebe3;
        border-radius: 20px;
    }
    .qr-card__instrucao {
        font-size: clamp(16px, 1.8vw, 22px);
        font-weight: 800;
        color: #1a221c;
        max-width: 42ch;
    }
    .qr-card__url {
        font-size: 12px;
        color: #5c6b61;
        word-break: break-all;
        max-width: 100%;
    }
    .qr-card__fixo {
        color: #2f6b32;
        font-size: 13px;
        font-weight: 800;
        background: #edf7ef;
        border: 1px solid #cfe6d2;
        border-radius: 999px;
        padding: 7px 14px;
    }
    .qr-side {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #dde5dc;
        box-shadow: var(--shadow);
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .qr-side h2 {
        margin: 0;
        font-size: 20px;
    }
    .qr-side ul {
        margin: 0;
        padding-left: 20px;
        color: #32415b;
        font-size: 14px;
        line-height: 1.65;
    }
    .qr-side li + li {
        margin-top: 8px;
    }
    .qr-side .btn {
        width: 100%;
    }
    .qr-side-acoes {
        display: grid;
        gap: 10px;
        margin-top: auto;
    }
    @media (max-width: 960px) {
        .qr-layout {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        nav, .no-print, .qr-side, .qr-topo {
            display: none !important;
        }
        body { background: #fff !important; }
        main { padding: 0 !important; max-width: none !important; }
        .qr-layout { display: block !important; }
        .qr-card { box-shadow: none !important; border: none !important; padding: 12px 0 !important; }
        .qr-card img { max-width: 560px !important; }
    }
</style>
@endsection

@section('content')
<div class="qr-palco" id="qr-palco">
    <div class="qr-topo no-print">
        <div>
            <h1>QR Code fixo da unidade</h1>
            <small>{{ $filial->nome }} • imprima e cole na parede</small>
        </div>
        <div class="dashboard-actions" style="margin-top:0">
            <button type="button" class="btn btn-secondary btn-sm" onclick="alternarTelaCheia()">Tela cheia</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">Imprimir pôster</button>
            <a href="{{ route('presencas.index') }}" class="btn btn-primary btn-sm">Voltar para presenças</a>
        </div>
    </div>

    <div class="qr-layout">
        <div class="qr-card">
            <div class="qr-card__unidade">{{ $filial->nome }}</div>
            <div class="qr-card__fixo">QR fixo • não muda por dia ou lista</div>
            <img src="{{ $qrDataUri }}" alt="QR Code fixo de presença da unidade {{ $filial->nome }}">
            <div class="qr-card__instrucao">Aponte a câmera do celular para confirmar sua presença</div>
            <div class="qr-card__url">{{ $urlQr }}</div>
        </div>

        <div class="qr-side no-print">
            <h2>Como funciona</h2>
            <ul>
                <li>Este é o QR Code padrão da unidade <strong>{{ $filial->nome }}</strong>. Imprima e deixe disponível na academia — ele permanece o mesmo em todos os dias e listas.</li>
                <li>O aluno escaneia com a câmera do celular, entra na conta de aluno e confirma a presença.</li>
                <li>A presença entra automaticamente na lista de hoje da unidade (no horário do aluno) ou na lista aberta para hoje.</li>
                <li>Só gere um novo QR se precisar invalidar o QR impresso anterior.</li>
            </ul>
            <div class="qr-side-acoes">
                <form method="POST" action="{{ route('presencas.unidade.regenerar-qr', $filial) }}" onsubmit="return confirm('Gerar um novo QR para {{ addslashes($filial->nome) }}? O QR já impresso na parede deixará de funcionar.')" style="margin:0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Gerar novo QR (opcional)</button>
                </form>
                <a href="{{ route('presencas.index') }}" class="btn btn-secondary">Voltar para as listas</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_scripts')
<script>
    function alternarTelaCheia() {
        const palco = document.getElementById('qr-palco');
        if (!document.fullscreenElement) {
            if (palco.requestFullscreen) {
                palco.requestFullscreen().catch(function () {});
            }
        } else if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }
</script>
@endsection
