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
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
        gap: 20px;
        align-items: stretch;
    }
    .qr-card {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #dde5dc;
        box-shadow: var(--shadow);
        padding: 26px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 12px;
    }
    .qr-card__unidade {
        font-size: clamp(22px, 3vw, 38px);
        font-weight: 900;
        letter-spacing: -.02em;
        line-height: 1.1;
        color: #1a221c;
    }
    .qr-card__data {
        font-size: 16px;
        font-weight: 800;
        color: #2f6b32;
    }
    .qr-card img {
        width: 100%;
        max-width: 430px;
        height: auto;
        display: block;
        background: #fff;
        padding: 8px;
        border: 1px solid #e3ebe3;
        border-radius: 20px;
    }
    .qr-card.is-inativo img {
        opacity: .28;
        filter: grayscale(1);
    }
    .qr-card__instrucao {
        font-size: clamp(15px, 1.6vw, 19px);
        font-weight: 800;
        color: #1a221c;
        max-width: 42ch;
    }
    .qr-card__url {
        font-size: 11.5px;
        color: #5c6b61;
        word-break: break-all;
        max-width: 100%;
    }
    .qr-side {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #dde5dc;
        box-shadow: var(--shadow);
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .qr-live-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .qr-live-header h2 {
        margin: 0;
        font-size: 20px;
    }
    .qr-live-dot {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 999px;
        background: #e9f2e9;
        color: #255a29;
        font-size: 12px;
        font-weight: 800;
    }
    .qr-live-dot::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2f6b32;
        box-shadow: 0 0 0 3px rgba(47,107,50,.18);
    }
    .qr-numero-grande {
        text-align: center;
        padding: 16px;
        border-radius: 18px;
        background: linear-gradient(180deg, #f4faf5 0%, #e9f4ea 100%);
        border: 1px solid #d5e8d7;
    }
    .qr-numero-grande > strong {
        display: block;
        font-size: clamp(44px, 6vw, 68px);
        line-height: 1;
        color: #255a29;
        font-weight: 900;
    }
    .qr-numero-grande > span {
        display: block;
        margin-top: 6px;
        color: #42604a;
        font-size: 13px;
        font-weight: 700;
    }
    .qr-numero-grande > span span {
        display: inline;
        margin: 0;
        color: inherit;
        font-size: inherit;
        font-weight: 800;
    }
    .qr-mini-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .qr-mini-stat {
        padding: 12px;
        border-radius: 14px;
        border: 1px solid #dde5dc;
        background: #f8faf7;
        text-align: center;
    }
    .qr-mini-stat strong {
        display: block;
        font-size: 22px;
        line-height: 1;
        color: #1a221c;
        font-weight: 900;
    }
    .qr-mini-stat span {
        display: block;
        margin-top: 5px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #5c6b61;
    }
    .qr-ultimos {
        display: grid;
        gap: 8px;
        overflow: auto;
        max-height: 320px;
    }
    .qr-ultimo-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #e3ebe3;
        border-radius: 12px;
        background: #fff;
    }
    .qr-ultimo-info strong {
        display: block;
        font-size: 14px;
        color: #1a221c;
    }
    .qr-ultimo-info span {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #5c6b61;
    }
    @media (max-width: 960px) {
        .qr-layout {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        nav, .no-print, .qr-side {
            display: none !important;
        }
        body { background: #fff !important; }
        main { padding: 0 !important; max-width: none !important; }
        .qr-layout { display: block !important; }
        .qr-card { box-shadow: none !important; border: none !important; padding: 0 !important; }
        .qr-card img { max-width: 520px !important; }
    }
</style>
@endsection

@section('content')
@inject('presencaService', 'App\Support\PresencaService')
<div class="qr-palco" id="qr-palco">
    <div class="qr-topo">
        <div>
            <h1>Presença via QR Code</h1>
            <small>{{ $lista->filial?->nome ?: 'Academia' }} • {{ optional($lista->data)->format('d/m/Y') }} • {{ $lista->horarioTreino?->descricao ?: 'Todos os horários' }}</small>
        </div>
        <div class="dashboard-actions no-print" style="margin-top:0">
            <button type="button" class="btn btn-secondary btn-sm" onclick="alternarTelaCheia()">Tela cheia</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">Imprimir QR</button>
            <a href="{{ route('presencas.show', $lista) }}" class="btn btn-primary btn-sm">Voltar para a lista</a>
        </div>
    </div>

    @if($lista->estaFechada())
        <div class="alert alert-danger" id="qr-aviso-fechada">
            <strong>Lista fechada.</strong> O QR Code não aceita novos check-ins até que a lista seja reaberta.
        </div>
    @elseif(!$listaDeHoje)
        <div class="alert alert-warning" style="background:#fff5e2;border-color:#f1dca8;color:#8a6418">
            <strong>QR inativo hoje.</strong> Este QR Code é válido somente em {{ optional($lista->data)->format('d/m/Y') }} (hoje é {{ $presencaService->hoje()->format('d/m/Y') }}).
        </div>
    @endif

    <div class="qr-layout">
        <div class="qr-card {{ ($lista->estaFechada() || !$listaDeHoje) ? 'is-inativo' : '' }}">
            <div class="qr-card__unidade">{{ $lista->filial?->nome ?: 'Academia' }}</div>
            <div class="qr-card__data">{{ optional($lista->data)->format('d/m/Y') }} • {{ $lista->horarioTreino?->descricao ?: 'Todos os horários' }}</div>
            <img src="{{ $qrDataUri }}" alt="QR Code de presença de {{ $lista->filial?->nome }} em {{ optional($lista->data)->format('d/m/Y') }}">
            <div class="qr-card__instrucao">Aponte a câmera do celular para confirmar sua presença</div>
            <div class="qr-card__url">{{ $urlQr }}</div>
        </div>

        <div class="qr-side">
            <div class="qr-live-header">
                <h2>Presenças confirmadas</h2>
                <span class="qr-live-dot">Ao vivo</span>
            </div>

            <div class="qr-numero-grande">
                <strong id="qr-presentes">{{ $resumo['presentes'] }}</strong>
                <span>presenças confirmadas • <span id="qr-confirmados">{{ $resumo['confirmados_esperados'] }}</span> de <span id="qr-esperados">{{ $resumo['esperados'] }}</span> esperados</span>
            </div>

            <div class="qr-mini-stats">
                <div class="qr-mini-stat">
                    <strong id="qr-faltantes">{{ $resumo['faltantes'] }}</strong>
                    <span>Faltantes</span>
                </div>
                <div class="qr-mini-stat">
                    <strong id="qr-visitantes">{{ $resumo['visitantes'] }}</strong>
                    <span>Visitantes</span>
                </div>
                <div class="qr-mini-stat">
                    <strong id="qr-fora-horario">{{ $resumo['fora_horario'] }}</strong>
                    <span>Fora do horário</span>
                </div>
            </div>

            <div>
                <h3 style="margin:0 0 10px;font-size:15px">Últimos check-ins</h3>
                <div class="qr-ultimos" id="qr-ultimos">
                    @include('presencas.partials.ultimos', ['ultimos' => $resumo['ultimos']])
                </div>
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
            (palco.requestFullscreen ? palco.requestFullscreen() : Promise.reject()).catch(function () {});
        } else {
            document.exitFullscreen();
        }
    }

    (function () {
        const url = @json(route('presencas.resumo', $lista));
        let failing = false;

        function setText(id, value) {
            const el = document.getElementById(id);
            if (el && value !== undefined && value !== null) {
                el.textContent = value;
            }
        }

        async function atualizar() {
            if (document.hidden) {
                return;
            }
            try {
                const resp = await fetch(url, {
                    headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                    credentials: 'same-origin'
                });
                if (!resp.ok) {
                    return;
                }
                const data = await resp.json();
                failing = false;
                setText('qr-presentes', data.presentes);
                setText('qr-confirmados', data.confirmados_esperados);
                setText('qr-esperados', data.esperados);
                setText('qr-faltantes', data.faltantes);
                setText('qr-visitantes', data.visitantes);
                setText('qr-fora-horario', data.fora_horario);
                const box = document.getElementById('qr-ultimos');
                if (box && typeof data.html === 'string') {
                    box.innerHTML = data.html;
                }
                if (data.fechada && !document.getElementById('qr-aviso-fechada')) {
                    window.location.reload();
                }
            } catch (e) {
                failing = true;
            }
        }

        setInterval(atualizar, 8000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                atualizar();
            }
        });
    })();
</script>
@endsection
