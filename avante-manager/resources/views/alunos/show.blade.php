@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
<style>
    .aluno-hero {
        background: linear-gradient(120deg, #0f1511 0%, #1d3823 46%, #5b1830 100%);
        color: #fff;
        padding: 28px 30px;
        border-radius: 22px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 44px rgba(15,21,17,.20);
    }
    .aluno-hero::before {
        content: '';
        position: absolute;
        top: -90px;
        right: -80px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,.12) 0%, transparent 68%);
        border-radius: 50%;
        pointer-events: none;
    }
    .aluno-hero::after {
        content: '';
        position: absolute;
        left: -90px;
        bottom: -130px;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(255,255,255,.07) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .aluno-hero-grid {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 22px;
        align-items: stretch;
    }
    .aluno-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.14);
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: .03em;
        text-transform: uppercase;
        margin-bottom: 12px;
        color: rgba(255,255,255,.92);
        backdrop-filter: blur(10px);
    }
    .aluno-hero-status-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 0;
    }
    .aluno-hero-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 18px;
        flex-wrap: wrap;
    }
    .aluno-hero-info__main {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
    }
    .aluno-hero-info .aluno-hero-badge {
        margin-bottom: 0;
    }
    .aluno-hero-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 999px;
        background: rgba(255,255,255,.11);
        border: 1px solid rgba(255,255,255,.16);
        color: #fff;
        font-size: 12px;
        font-weight: 800;
    }
    .aluno-hero-status__dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #86efac;
        box-shadow: 0 0 0 3px rgba(134,239,172,.18);
    }
    .aluno-hero-status.is-inativo .aluno-hero-status__dot {
        background: #fca5a5;
        box-shadow: 0 0 0 3px rgba(252,165,165,.18);
    }
    .aluno-hero-status.is-pausado .aluno-hero-status__dot {
        background: #fcd34d;
        box-shadow: 0 0 0 3px rgba(252,211,77,.18);
    }
    .aluno-hero-since {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,.70);
        padding: 6px 2px;
    }
    .aluno-hero-quote {
        font-size: 14px;
        font-style: italic;
        line-height: 1.55;
        color: rgba(255,255,255,.74);
        max-width: 520px;
        margin: 0;
    }
    .aluno-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 0;
    }
    .aluno-hero-actions .btn {
        min-height: 38px;
        padding: 8px 13px;
        font-size: 12.5px;
        border-radius: 11px;
    }
    .aluno-hero-actions .btn-primary {
        background: #fff;
        color: #1a221c;
        box-shadow: 0 8px 18px rgba(0,0,0,.16);
    }
    .aluno-hero-actions .btn-primary:hover {
        background: #f1f6f1;
        color: #1a221c;
    }
    .aluno-hero-actions .btn-danger-soft {
        background: rgba(255,255,255,.10);
        color: #fff;
        border-color: rgba(255,255,255,.22);
    }
    .aluno-hero-actions .btn-danger-soft:hover {
        background: rgba(255,255,255,.17);
        color: #fff;
        border-color: rgba(255,255,255,.30);
    }
    .aluno-hero-actions .btn-outline-secondary {
        background: rgba(255,255,255,.07);
        color: #fff;
        border-color: rgba(255,255,255,.18);
    }
    .aluno-hero-actions .btn-outline-secondary:hover {
        background: rgba(255,255,255,.13);
        color: #fff;
    }
    .belt-showcase {
        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.20);
        border-radius: 22px;
        padding: 20px 24px 22px;
        backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.12), 0 14px 34px rgba(0,0,0,.16);
        min-width: 0;
        width: 100%;
    }
    .belt-showcase__head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    .belt-showcase__eyebrow {
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: .09em;
        text-transform: uppercase;
        color: rgba(255,255,255,.78);
    }
    .belt-showcase__grau {
        font-size: 14px;
        font-weight: 800;
        color: #fff;
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.20);
        padding: 7px 14px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .belt-stage {
        padding: 14px 0 18px;
    }
    .belt {
        --belt-color: #f3f3ee;
        --belt-tip: #141414;
        --belt-tip-width: 170px;
        position: relative;
        height: 88px;
        border-radius: 18px;
        margin: 0 auto;
        max-width: 780px;
        width: 100%;
        background: linear-gradient(180deg, rgba(255,255,255,.24), rgba(255,255,255,0) 36%, rgba(0,0,0,.12)), var(--belt-color);
        box-shadow: 0 16px 32px rgba(0,0,0,.30), inset 0 2px 0 rgba(255,255,255,.25), inset 0 -4px 7px rgba(0,0,0,.16);
    }
    .belt__center-stripe {
        position: absolute;
        left: 0;
        right: var(--belt-tip-width);
        top: 50%;
        transform: translateY(-50%);
        height: 13px;
        z-index: 1;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,.08);
        pointer-events: none;
    }
    .belt__name {
        position: absolute;
        left: calc((100% - var(--belt-tip-width)) / 2);
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        margin: 0;
        width: max-content;
        max-width: calc(100% - var(--belt-tip-width) - 48px);
        text-align: center;
        font-size: clamp(24px, 3.4vw, 38px);
        font-weight: 900;
        line-height: 1;
        letter-spacing: .02em;
        text-transform: uppercase;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: var(--belt-text, #ffffff);
        text-shadow: var(--belt-text-shadow, 0 1px 2px rgba(0,0,0,.20));
    }
    .belt__name.has-center-stripe {
        padding: 7px 22px;
        border-radius: 999px;
        background: var(--belt-color);
        box-shadow: 0 2px 10px rgba(0,0,0,.14), inset 0 0 0 1px rgba(255,255,255,.10);
    }
    .belt__special-stripes {
        position: absolute;
        left: 14px;
        top: 8px;
        bottom: 8px;
        z-index: 2;
        display: flex;
        align-items: stretch;
        gap: 5px;
        width: max-content;
        max-width: 112px;
        overflow: hidden;
    }
    .belt__special-stripe {
        display: block;
        flex: 0 0 14px;
        width: 14px;
        border-radius: 4px;
        box-shadow: 0 0 0 2px rgba(255,255,255,.85), 0 2px 6px rgba(0,0,0,.28);
    }
    .belt.has-special-stripes .belt__name {
        left: calc((100% - var(--belt-tip-width)) / 2 + 46px);
        max-width: calc(100% - var(--belt-tip-width) - 132px);
    }
    .belt-special-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 12px;
        margin-top: 11px;
        padding-top: 11px;
        border-top: 1px solid rgba(255,255,255,.12);
    }
    .belt-special-legend__item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(255,255,255,.55);
    }
    .belt-special-legend__item.is-earned {
        color: #fff;
        font-weight: 700;
    }
    .belt-special-legend__dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,.35);
        box-shadow: 0 0 0 1px rgba(0,0,0,.15);
        opacity: .45;
        flex-shrink: 0;
    }
    .belt-special-legend__item.is-earned .belt-special-legend__dot {
        opacity: 1;
        border-color: rgba(255,255,255,.85);
    }
    .special-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 14px;
    }
    .special-item {
        border: 1px solid #dde5dc;
        border-left: 5px solid var(--cor, #dde5dc);
        border-radius: 16px;
        padding: 14px 16px;
        background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
    }
    .belt__tip {
        position: absolute;
        top: 0;
        bottom: 0;
        right: 0;
        width: var(--belt-tip-width);
        border-radius: 0 18px 18px 0;
        background: linear-gradient(180deg, rgba(255,255,255,.14), rgba(0,0,0,.25)), var(--belt-tip);
        box-shadow: inset 1px 0 0 rgba(255,255,255,.10), -4px 0 10px rgba(0,0,0,.10);
        z-index: 3;
    }
    .belt__stripes {
        position: absolute;
        top: 8px;
        bottom: 8px;
        right: 20px;
        display: flex;
        align-items: stretch;
        gap: 7px;
        width: max-content;
    }
    .belt__stripe {
        display: block;
        flex: 0 0 18px;
        width: 18px;
        border-radius: 4px;
        background: linear-gradient(180deg, #ffffff 0%, #ecece5 100%);
        box-shadow: 0 0 0 1px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.6);
        opacity: .97;
    }
    .belt-showcase__footer {
        display: flex;
        justify-content: space-between;
        gap: 8px 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .belt-showcase__name {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -.01em;
    }
    .belt-showcase__last {
        font-size: 13px;
        color: rgba(255,255,255,.72);
    }
    .aluno-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    .aluno-card-main {
        grid-column: span 2;
    }
    .aluno-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.06);
        transition: all 0.3s ease;
    }
    .aluno-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    .aluno-card-title {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6a7a6d;
        margin-bottom: 12px;
    }
    .aluno-card-value {
        font-size: 32px;
        font-weight: 900;
        color: #1d281f;
        margin-bottom: 8px;
    }
    .aluno-card-hint {
        font-size: 13px;
        color: #8a9b8d;
        line-height: 1.5;
    }
    .aluno-card-status-ok {
        border-left: 4px solid #48a868;
        background: linear-gradient(135deg, rgba(72,168,104,.08) 0%, rgba(72,168,104,.02) 100%);
    }
    .aluno-card-status-warning {
        border-left: 4px solid #f59e0b;
        background: linear-gradient(135deg, rgba(245,158,11,.08) 0%, rgba(245,158,11,.02) 100%);
    }
    .aluno-card-status-late {
        border-left: 4px solid #c7515b;
        background: linear-gradient(135deg, rgba(199,81,91,.08) 0%, rgba(199,81,91,.02) 100%);
    }
    .aluno-progress-bar {
        width: 100%;
        height: 8px;
        background: #e0e8db;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 12px;
    }
    .aluno-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #2f6b32 0%, #7e1d3d 100%);
        transition: width 0.3s ease;
    }
    @media (max-width: 768px) {
        .aluno-card-grid {
            grid-template-columns: 1fr;
            gap: 14px;
            margin-bottom: 22px;
        }
        .aluno-card-main {
            grid-column: span 1;
        }
        .aluno-card {
            padding: 20px;
            border-radius: 14px;
        }
        .aluno-card-value {
            font-size: 26px;
        }
        .aluno-hero {
            padding: 18px 16px;
            border-radius: 16px;
            margin-bottom: 20px;
        }
        .aluno-hero-grid {
            gap: 16px;
        }
        .belt-showcase {
            padding: 14px;
            border-radius: 16px;
        }
        .belt-showcase__head {
            margin-bottom: 6px;
        }
        .belt-stage {
            padding: 10px 0 12px;
        }
        .belt {
            height: 58px;
            border-radius: 13px;
            --belt-tip-width: 104px;
        }
        .belt__name {
            max-width: calc(100% - var(--belt-tip-width) - 22px);
            font-size: clamp(14px, 4.6vw, 19px);
        }
        .belt__name.has-center-stripe {
            padding: 4px 11px;
        }
        .belt__special-stripes {
            left: 8px;
            top: 6px;
            bottom: 6px;
            gap: 3px;
            max-width: 74px;
        }
        .belt__special-stripe {
            flex-basis: 10px;
            width: 10px;
        }
        .belt.has-special-stripes .belt__name {
            left: calc((100% - var(--belt-tip-width)) / 2 + 27px);
            max-width: calc(100% - var(--belt-tip-width) - 76px);
        }
        .belt__center-stripe {
            height: 9px;
        }
        .belt__tip {
            border-radius: 0 13px 13px 0;
        }
        .belt__stripes {
            top: 6px;
            bottom: 6px;
            right: 12px;
            gap: 4px;
        }
        .belt__stripe {
            flex-basis: 12px;
            width: 12px;
        }
        .belt-showcase__name {
            font-size: 19px;
        }
        .belt-showcase__last {
            font-size: 11.5px;
        }
        .belt-special-legend {
            gap: 6px 10px;
            margin-top: 8px;
            padding-top: 8px;
        }
        .belt-special-legend__item {
            font-size: 10.5px;
        }
        .aluno-hero-info {
            gap: 14px;
            align-items: flex-start;
        }
        .aluno-hero-info__main {
            width: 100%;
        }
        .aluno-hero-actions {
            width: 100%;
        }
        .aluno-hero-actions form {
            flex: 1 1 120px;
        }
        .aluno-hero-actions form .btn {
            width: 100%;
        }
        .aluno-hero-actions .btn {
            flex: 1 1 auto;
        }
    }
    @media (max-width: 420px) {
        .belt {
            height: 54px;
            --belt-tip-width: 94px;
        }
        .belt__special-stripe {
            flex-basis: 9px;
            width: 9px;
        }
        .belt__special-stripes {
            max-width: 64px;
        }
        .belt.has-special-stripes .belt__name {
            left: calc((100% - var(--belt-tip-width)) / 2 + 24px);
            max-width: calc(100% - var(--belt-tip-width) - 66px);
        }
        .belt__stripe {
            flex-basis: 10px;
            width: 10px;
        }
    }
    @media (max-width: 480px) {
        .belt.has-special-stripes .belt__name {
            font-size: 14px;
        }
    }
    .presenca-hoje {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 16px 18px;
        border-radius: 16px;
        border: 1px solid #dde5dc;
        background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
    }
    .presenca-hoje.is-confirmada {
        border-color: #bfe5c5;
        background: linear-gradient(180deg, #effaf1 0%, #e3f5e7 100%);
    }
    .presenca-hoje__icone {
        font-size: 26px;
        line-height: 1;
        flex-shrink: 0;
    }
    .presenca-hoje__linha {
        font-size: 13.5px;
        color: #32415b;
        margin-top: 4px;
        line-height: 1.5;
    }
    .presenca-hoje strong {
        color: #1a221c;
    }
    #presencas {
        scroll-margin-top: 96px;
    }
    #minha-presenca-container.presenca-flash {
        animation: presencaPulse .9s ease;
        border-radius: 16px;
    }
    @keyframes presencaPulse {
        0% { box-shadow: 0 0 0 0 rgba(47,107,50,.35); }
        100% { box-shadow: 0 0 0 14px rgba(47,107,50,0); }
    }
    .galeria-filtros {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .galeria-filtro {
        border: 1px solid #d5dfd5;
        background: #fff;
        color: #32415b;
        min-height: 34px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: none;
    }
    .galeria-filtro:hover {
        transform: none;
        box-shadow: none;
        background: #f4f8f4;
        color: #1a221c;
    }
    .galeria-filtro.is-active {
        background: linear-gradient(135deg, var(--brand) 0%, var(--brand-2) 100%);
        color: #fff;
        border-color: transparent;
    }
    .galeria-carrossel {
        display: grid;
        gap: 14px;
    }
    .galeria-viewport {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        background: #101712;
        border: 1px solid #dde5dc;
    }
    .galeria-trilha {
        display: flex;
        transition: transform .35s ease;
    }
    .galeria-slide {
        flex: 0 0 100%;
        min-width: 100%;
        display: flex;
        flex-direction: column;
        background: #101712;
    }
    .galeria-slide img {
        width: 100%;
        height: min(52vh, 520px);
        object-fit: contain;
        background: #101712;
        display: block;
    }
    .galeria-caption {
        padding: 12px 16px;
        background: linear-gradient(180deg, #162019 0%, #101712 100%);
        color: #fff;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .galeria-caption__data {
        font-size: 14px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .galeria-hoje-chip {
        display: inline-flex;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e9f2e9;
        color: #255a29;
        font-size: 11px;
        font-weight: 800;
    }
    .galeria-caption__unidade {
        font-size: 12px;
        color: rgba(255,255,255,.75);
        font-weight: 600;
    }
    .galeria-caption__legenda {
        font-size: 13px;
        color: rgba(255,255,255,.9);
        line-height: 1.45;
    }
    .galeria-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 54px;
        min-height: 0;
        padding: 0;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,.22);
        background: rgba(15,21,17,.55);
        color: #fff;
        font-size: 30px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(6px);
        z-index: 2;
    }
    .galeria-nav:hover {
        background: rgba(15,21,17,.78);
        transform: translateY(-50%);
        box-shadow: none;
        color: #fff;
    }
    .galeria-nav--prev { left: 10px; }
    .galeria-nav--next { right: 10px; }
    .galeria-rodape {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .galeria-contador {
        font-size: 12.5px;
        font-weight: 800;
        color: #32415b;
        white-space: nowrap;
    }
    .galeria-thumbs {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding: 2px 2px 6px;
        flex: 1;
        min-width: 0;
    }
    .galeria-thumb {
        flex: 0 0 auto;
        width: 76px;
        height: 58px;
        min-height: 0;
        padding: 0;
        border-radius: 10px;
        border: 2px solid transparent;
        background: #edf2ee;
        overflow: hidden;
        box-shadow: none;
    }
    .galeria-thumb:hover {
        transform: none;
        box-shadow: none;
        border-color: #b7cdbb;
    }
    .galeria-thumb.is-active {
        border-color: var(--brand);
        box-shadow: 0 0 0 2px rgba(47,107,50,.18);
    }
    .galeria-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .galeria-thumb.is-hidden,
    .galeria-slide.is-hidden {
        display: none;
    }
    .galeria-vazio-filtro {
        text-align: center;
        color: #5c6b61;
        font-size: 13.5px;
        padding: 18px;
        border: 1px dashed #d5dfd5;
        border-radius: 14px;
        background: #f8faf7;
    }
    @media (max-width: 640px) {
        .galeria-slide img { height: min(46vh, 360px); }
        .galeria-nav { width: 38px; height: 46px; font-size: 24px; }
        .galeria-thumb { width: 64px; height: 48px; }
    }
</style>
@endsection

@section('content')
@php
    $statusMensalidade = $mensalidadeStatus ?? ['label' => 'Sem dados', 'class' => 'neutral', 'next_due' => null, 'days_left' => null, 'alert' => false];
    $alunoViewOnly = auth()->user()?->isAluno() ?? false;
    $frases = [
        '"A consistência vence a resistência. No tatame e na vida."',
        '"Não é sobre ser melhor que os outros. É sobre ser melhor que você era ontem."',
        '"O Jiu-Jitsu é xadrez corporal. Cada movimento tem um propósito."',
        '"Faixa preta é apenas o início da jornada."',
        '"No tatame, não há atalhos. Apenas dedicação e disciplina."',
        '"Você é mais forte do que pensa. Venha treinar e descubra."',
    ];
    $fraseAleatoria = $frases[array_rand($frases)];

    $belt = \App\Support\GraduacaoFaixas::dados($aluno->faixa);
    $grauAtual = max(0, (int) ($aluno->grau ?? 0));
    $listrasVisiveis = min($grauAtual, 8);
    $statusAlunoClasse = in_array($aluno->status, ['ativo', 'inativo', 'pausado'], true) ? $aluno->status : 'inativo';
    $grauOpcoesMax = max(4, $grauAtual, (int) old('grau_novo', $grauAtual));
@endphp

<div class="dashboard-shell">
    <div class="aluno-hero">
        <div class="aluno-hero-grid">
            <div class="belt-showcase">
                <div class="belt-showcase__head">
                    <span class="belt-showcase__eyebrow">Graduação atual</span>
                    <span class="belt-showcase__grau">{{ $grauAtual }}º grau</span>
                </div>
                <div class="belt-stage">
                    <div class="belt {{ $listrasEspeciais->isNotEmpty() ? 'has-special-stripes' : '' }}" style="--belt-color: {{ $belt['cor'] }}; --belt-tip: {{ $belt['ponta'] }}; --belt-text: {{ $belt['texto'] }}; --belt-text-shadow: {{ $belt['texto_sombra'] }};">
                        @if($listrasEspeciais->isNotEmpty())
                            <span class="belt__special-stripes">
                                @foreach($listrasEspeciais as $corEspecial)
                                    <span class="belt__special-stripe" style="background: {{ $corEspecial }};"></span>
                                @endforeach
                            </span>
                        @endif
                        @if(!empty($belt['listra_central']))
                            <span class="belt__center-stripe" style="background: {{ $belt['listra_central'] }};"></span>
                        @endif
                        <h1 class="belt__name {{ !empty($belt['listra_central']) ? 'has-center-stripe' : '' }}" title="{{ $aluno->nome }}">{{ $aluno->nome }}</h1>
                        <span class="belt__tip">
                            <span class="belt__stripes">
                                @for($i = 0; $i < $listrasVisiveis; $i++)
                                    <span class="belt__stripe"></span>
                                @endfor
                            </span>
                        </span>
                    </div>
                </div>
                <div class="belt-showcase__footer">
                    <span class="belt-showcase__name">Faixa {{ $belt['nome'] }}</span>
                    <span class="belt-showcase__last">Última graduação: {{ optional($aluno->data_ultima_graduacao)->format('d/m/Y') ?: 'sem registro' }}</span>
                </div>
                @if($elegivelGraduacaoEspecial)
                    @php
                        $criteriosLegenda = $criteriosEspeciais->where('ativo', true);
                    @endphp
                    @if($criteriosLegenda->count() > 0)
                        <div class="belt-special-legend">
                            @foreach($criteriosLegenda as $criterioEspecial)
                                @php
                                    $ganhoLegenda = $grausEspeciaisPorCriterio->get($criterioEspecial->id);
                                @endphp
                                <span class="belt-special-legend__item {{ $ganhoLegenda ? 'is-earned' : '' }}" title="{{ $criterioEspecial->nome }}{{ $ganhoLegenda ? ' — concedido em ' . optional($ganhoLegenda->concedido_em)->format('d/m/Y') : ' — pendente' }}">
                                    <span class="belt-special-legend__dot" style="background: {{ $criterioEspecial->cor }};"></span>
                                    {{ $criterioEspecial->nome }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>

            <div class="aluno-hero-info">
                <div class="aluno-hero-info__main">
                    <div class="aluno-hero-badge">Unidade: {{ $aluno->filial?->nome ?: 'Avante' }}</div>
                    <div class="aluno-hero-status-row">
                        <span class="aluno-hero-status is-{{ $statusAlunoClasse }}">
                            <span class="aluno-hero-status__dot"></span>
                            {{ ucfirst($aluno->status) }}
                        </span>
                        @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                            <span class="aluno-hero-since">Membro desde {{ optional($aluno->data_inicio)->format('M/Y') ?: '-' }}</span>
                        @endif
                    </div>
                    <p class="aluno-hero-quote">{{ $fraseAleatoria }}</p>
                </div>
                @if(!$alunoViewOnly && (auth()->user()?->isAdmin() || auth()->user()?->isProfessor()))
                    <div class="aluno-hero-actions">
                        <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-primary">Editar aluno</a>
                        <form method="POST" action="{{ route('alunos.status.toggle', $aluno) }}" onsubmit="return confirm('{{ $aluno->status === 'ativo' ? 'Desativar este aluno?' : 'Reativar este aluno?' }}')" style="margin:0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger-soft">
                                {{ $aluno->status === 'ativo' ? 'Desativar aluno' : 'Reativar aluno' }}
                            </button>
                        </form>
                        <a href="{{ route('alunos.index') }}" class="btn btn-outline-secondary">Voltar</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:18px">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:18px">
            <strong>Corrija os erros:</strong>
            <ul style="margin:6px 0 0 18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('presenca_sucesso'))
        <div class="alert alert-success" style="margin-bottom:18px">✅ {{ session('presenca_sucesso') }}</div>
    @endif

    <div class="aluno-card-grid">
        <div class="aluno-card aluno-card-main aluno-card-status-{{ $statusMensalidade['class'] }}">
            <span class="aluno-card-title">💰 Mensalidade</span>
            <div class="aluno-card-value">{{ $statusMensalidade['label'] }}</div>
            <div class="aluno-card-hint">
                📅 Próximo vencimento: <strong>{{ optional($statusMensalidade['next_due'])->format('d/m/Y') ?: 'sem data' }}</strong>
                <br>
                💵 Valor: <strong>R$ {{ number_format((float) $aluno->valor_mensalidade, 2, ',', '.') }}</strong> — Dia {{ $aluno->dia_mensalidade }}
            </div>
            @if($statusMensalidade['alert'])
                <div style="margin-top: 16px; padding: 12px; background: rgba(0,0,0,.05); border-radius: 8px; font-size: 13px;">
                    <strong>⚠️ Atenção:</strong>
                    @if($statusMensalidade['days_left'] !== null && $statusMensalidade['days_left'] > 0)
                        Faltam {{ $statusMensalidade['days_left'] }} dia{{ $statusMensalidade['days_left'] === 1 ? '' : 's' }} para vencer.
                    @elseif($statusMensalidade['days_left'] === 0)
                        O vencimento é hoje!
                    @else
                        Já venceu há {{ abs($statusMensalidade['days_left']) }} dia{{ abs($statusMensalidade['days_left']) === 1 ? '' : 's' }}.
                    @endif
                </div>
            @endif
        </div>

        <div class="aluno-card">
            <span class="aluno-card-title">📚 Treinos</span>
            <div style="margin: 16px 0;">
                <div style="font-size: 13px; margin-bottom: 8px;"><strong>Horário:</strong> {{ $aluno->horarioTreino?->descricao ?: '-' }}</div>
                <div style="font-size: 13px;"><strong>Modalidades:</strong> {{ implode(', ', $aluno->modalidades ?? []) ?: '-' }}</div>
            </div>
        </div>
    </div>

    @inject('presencaService', 'App\Support\PresencaService')
    <div class="card mb-4" id="presencas">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Presenças</span>
            @if($alunoViewOnly)
                <span class="badge badge-success">Atualiza automaticamente</span>
            @endif
        </div>
        <div class="card-body">
            @if($alunoViewOnly)
                <p class="text-muted" style="margin:0 0 14px;font-size:13px">
                    Escaneie o QR Code exibido pelo professor na academia para confirmar sua presença.
                    Esta página pode ficar aberta: a confirmação aparece aqui automaticamente.
                </p>
                <div id="minha-presenca-container" data-chave="{{ $presencaChave }}" data-status-url="{{ route('presencas.minha') }}">
                    {!! $presencasParcialHtml !!}
                </div>
            @else
                @if($presencaHistorico->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Data</th>
                                <th>Unidade</th>
                                <th>Horário</th>
                                <th>Registrado</th>
                                <th>Origem</th>
                                <th>Registrado por</th>
                                <th>Observação</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($presencaHistorico as $presenca)
                                <tr>
                                    <td style="white-space:nowrap">{{ optional($presenca['data'])->format('d/m/Y') ?: '-' }}</td>
                                    <td>
                                        <strong>{{ $presenca['unidade_treino'] }}</strong>
                                        @if($presenca['outra_unidade'])
                                            <div style="margin-top:4px"><span class="badge badge-warning">Fora da unidade</span></div>
                                        @endif
                                    </td>
                                    <td>{{ $presenca['horario'] }}</td>
                                    <td style="white-space:nowrap">{{ $presencaService->formatarDataHoraLocal($presenca['registrado_em']) }}</td>
                                    <td>
                                        <span class="badge {{ $presenca['origem'] === 'manual' ? 'badge-neutral' : 'badge-success' }}">
                                            {{ $presenca['origem'] === 'manual' ? 'Manual' : 'QR Code' }}
                                        </span>
                                    </td>
                                    <td>{{ $presenca['registrado_por'] ?: '-' }}</td>
                                    <td>{{ $presenca['observacao'] ?: '-' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted" style="margin:0">Nenhuma presença registrada ainda.</p>
                @endif
            @endif
        </div>
    </div>

    @include('alunos.partials.galeria-treinos', ['galeriaFotos' => $galeriaFotos ?? collect(), 'hojeGaleria' => $hojeGaleria ?? null])

    @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
    <div class="card mb-4">
        <div class="card-header">Informações Pessoais</div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Nome</strong>{{ $aluno->nome }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Data Nascimento</strong>{{ optional($aluno->data_nascimento)->format('d/m/Y') }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Telefone</strong>{{ $aluno->telefone }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Email</strong>{{ $aluno->email }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">CPF</strong>{{ $aluno->cpf ?: '-' }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Data Início</strong>{{ optional($aluno->data_inicio)->format('d/m/Y') }}</div>
                <div><strong style="display:block;margin-bottom:4px;color:#243126">Filial</strong>{{ $aluno->filial?->nome }}</div>
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
    @php
        $loginAlunoCpf = $aluno->cpf ?: $aluno->responsavel_cpf;
        $loginAlunoCpf = $loginAlunoCpf ? preg_replace('/\D+/', '', $loginAlunoCpf) : null;
    @endphp
    <div class="card mb-4" id="redefinir-senha">
        <div class="card-header">Acesso do Aluno</div>
        <div class="card-body">
            <div style="display:flex;flex-wrap:wrap;gap:10px 18px;align-items:center;margin-bottom:14px">
                <span style="color:#5c6b61;font-size:14px">
                    Login do aluno:
                    <strong style="color:#1a221c">{{ $loginAlunoCpf ?: 'sem CPF cadastrado' }}</strong>
                    @if($loginAlunoCpf && $aluno->email) <span>ou</span> <strong style="color:#1a221c">{{ $aluno->email }}</strong> @endif
                </span>
                @if($alunoUser)
                    <span class="badge badge-success">Conta de acesso ativa</span>
                @else
                    <span class="badge badge-warning">Sem conta de acesso</span>
                @endif
            </div>

            <p style="color:#5c6b61;font-size:13px;margin-bottom:16px">
                @if($alunoUser)
                    Defina uma nova senha para o aluno em caso de esquecimento. A senha anterior será substituída imediatamente.
                @else
                    Este aluno ainda não possui conta de acesso. Ao salvar uma nova senha, a conta será criada automaticamente com o CPF ou e-mail cadastrado.
                @endif
            </p>

            <form method="POST" action="{{ route('alunos.password.update', $aluno) }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;align-items:end">
                @csrf
                @method('PATCH')
                <div>
                    <label class="form-label">Nova senha</label>
                    <input type="password" name="password" class="form-control" minlength="6" required autocomplete="new-password">
                </div>
                <div>
                    <label class="form-label">Confirmar nova senha</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="6" required autocomplete="new-password">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="width:100%">Alterar senha do aluno</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @php
        $podeGerenciarFace = auth()->user()?->isAdmin() || auth()->user()?->isProfessor();
        $temFaceAtiva = $alunoFace && $alunoFace->ativo && $alunoFace->consentimento_aceito_em;
    @endphp
    @if($podeGerenciarFace || ($alunoViewOnly && $temFaceAtiva))
    <div class="card mb-4" id="reconhecimento-facial">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Reconhecimento facial</span>
            @if($temFaceAtiva)
                <span class="badge badge-success">Ativo</span>
            @else
                <span class="badge badge-neutral">Sem cadastro</span>
            @endif
        </div>
        <div class="card-body">
            @if($podeGerenciarFace)
                <p class="text-muted" style="margin:0 0 16px;font-size:13px;line-height:1.55">
                    Cadastre uma foto frontal e nítida do aluno para que o sistema reconheça o rosto nas fotos dos treinos e marque a presença automaticamente.
                    O processamento do rosto acontece no navegador; a imagem fica salva apenas para essa finalidade.
                    O aluno pode continuar usando QR/manual e pode solicitar a remoção dos dados faciais a qualquer momento.
                </p>

                @if($temFaceAtiva)
                    <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-bottom:18px;padding:14px;border:1px solid #dde5dc;border-radius:16px;background:linear-gradient(180deg,#ffffff 0%,#f8faf7 100%)">
                        @if($alunoFace->foto_arquivo)
                            <img src="{{ route('alunos.face.foto', $aluno) }}" alt="Foto de referência de {{ $aluno->nome }}" style="width:84px;height:84px;border-radius:16px;object-fit:cover;border:2px solid #dde5dc;flex-shrink:0">
                        @endif
                        <div style="min-width:0;flex:1">
                            <strong style="display:block;color:#1a221c">Cadastro facial ativo</strong>
                            <div style="font-size:12.5px;color:#5c6b61;line-height:1.5;margin-top:4px">
                                Consentimento registrado em {{ optional($alunoFace->consentimento_aceito_em)->format('d/m/Y H:i') ?: '-' }}
                                @if($alunoFace->registradoPor)
                                    por {{ $alunoFace->registradoPor->name }}
                                @endif
                            </div>
                        </div>
                        <form method="POST" action="{{ route('alunos.face.destroy', $aluno) }}" onsubmit="return confirm('Remover os dados faciais de {{ addslashes($aluno->nome) }}? Ele deixará de ser reconhecido automaticamente nas fotos.')" style="margin:0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Remover dados faciais</button>
                        </form>
                    </div>
                @endif

                <form method="POST" action="{{ route('alunos.face.store', $aluno) }}" enctype="multipart/form-data" id="reconhecimento-face-form" style="display:grid;gap:14px">
                    @csrf
                    <input type="hidden" name="descriptor" id="reconhecimento-face-descriptor" value="">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;align-items:end">
                        <div>
                            <label class="form-label" for="reconhecimento-face-foto">{{ $temFaceAtiva ? 'Substituir foto de referência' : 'Foto de referência' }}</label>
                            <input type="file" name="foto" id="reconhecimento-face-foto" accept="image/jpeg,image/png,image/webp" capture="user" required>
                            <small class="text-muted" style="display:block;margin-top:6px;font-size:12px">Foto frontal, nítida, com apenas o aluno.</small>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary" id="reconhecimento-face-submit" style="width:100%">Salvar foto de reconhecimento</button>
                        </div>
                    </div>
                    <label style="display:flex;gap:10px;align-items:flex-start;font-size:13px;color:#32415b;line-height:1.5;cursor:pointer">
                        <input type="checkbox" name="consentimento" value="1" required style="margin-top:2px;flex-shrink:0">
                        <span>Confirmo que o aluno (ou o responsável, se menor de idade) autorizou o uso da foto para reconhecimento facial de presença, ciente de que pode solicitar a remoção a qualquer momento.</span>
                    </label>
                    <div id="reconhecimento-face-status" class="text-muted" style="font-size:12.5px;font-weight:700" aria-live="polite"></div>
                </form>
            @else
                <p class="text-muted" style="margin:0 0 14px;font-size:13px;line-height:1.55">
                    Seus dados de reconhecimento facial estão cadastrados para marcar presença automaticamente nas fotos dos treinos.
                </p>
                <form method="POST" action="{{ route('alunos.face.destroy', $aluno) }}" onsubmit="return confirm('Remover seus dados de reconhecimento facial?')" style="margin:0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Remover meus dados faciais</button>
                </form>
            @endif
        </div>
    </div>
    @endif


    @if($aluno->filial_id)
    <div class="card mb-4" id="professores-unidade">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Professores da Unidade</span>
            <span class="badge badge-success">{{ $aluno->filial?->nome }}</span>
        </div>
        <div class="card-body">
            @if($professoresUnidade->count() > 0)
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px">
                    @foreach($professoresUnidade as $professor)
                        @php
                            $fotoProfessor = $professor->profile_photo ? asset('storage/' . $professor->profile_photo) : null;
                        @endphp
                        <div style="border:1px solid #dde5dc;border-radius:16px;padding:16px;background:linear-gradient(180deg,#ffffff 0%,#f8faf7 100%);display:flex;gap:14px;align-items:flex-start">
                            @if($fotoProfessor)
                                <img src="{{ $fotoProfessor }}" alt="Foto de {{ $professor->name }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid #dde5dc;flex-shrink:0">
                            @else
                                <div style="width:52px;height:52px;border-radius:50%;background:#e9f2e9;color:#2f6b32;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:18px;border:2px solid #dde5dc;flex-shrink:0">{{ strtoupper(mb_substr($professor->name ?? 'P', 0, 1)) }}</div>
                            @endif
                            <div style="min-width:0">
                                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:4px">
                                    <strong style="color:#1a221c">{{ $professor->name }}</strong>
                                    <span class="badge badge-neutral">{{ $professor->faixa ?: '-' }} / {{ $professor->grau ?? 0 }}</span>
                                </div>
                                <div style="font-size:13px;color:#5c6b61;margin-top:3px;word-break:break-word">📧 {{ $professor->email ?: '-' }}</div>
                                <div style="font-size:13px;color:#5c6b61;margin-top:3px">📱 {{ $professor->telefone ?: '-' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted" style="margin:0">Nenhum professor vinculado a esta unidade no momento.</p>
            @endif
        </div>
    </div>
    @endif

    @if($elegivelGraduacaoEspecial)
    @php
        $criteriosAtivosComportamento = $criteriosEspeciais->where('ativo', true);
        $criteriosAtivosIds = $criteriosAtivosComportamento->pluck('id')->all();
        $outrosRegistrosComportamento = $grausEspeciais->filter(function ($registro) use ($criteriosAtivosIds) {
            return $registro->criterio_id === null || !in_array($registro->criterio_id, $criteriosAtivosIds);
        });
    @endphp
    <div class="card mb-4" id="graus-comportamento">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <span>Graus de Comportamento</span>
            <span class="badge badge-neutral">Kids / Juvenil</span>
        </div>
        <div class="card-body">
            <p style="color:#5c6b61;font-size:13px;margin-bottom:16px">
                Reconhecimento por comportamento, disciplina, escola/presença e bons hábitos. As cores conquistadas aparecem na ponta esquerda da faixa.
            </p>

            @if($criteriosAtivosComportamento->count() > 0)
                <div class="special-grid" style="margin-bottom:18px">
                    @foreach($criteriosAtivosComportamento as $criterioComportamento)
                        @php
                            $registroComportamento = $grausEspeciaisPorCriterio->get($criterioComportamento->id);
                        @endphp
                        <div class="special-item" style="--cor: {{ $criterioComportamento->cor }};">
                            <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start">
                                <div style="display:flex;align-items:center;gap:10px;min-width:0">
                                    <span style="width:22px;height:22px;border-radius:50%;background:{{ $criterioComportamento->cor }};border:2px solid #fff;box-shadow:0 0 0 1px #d7e1d6;flex-shrink:0"></span>
                                    <strong style="color:#1a221c">{{ $criterioComportamento->nome }}</strong>
                                </div>
                                <span class="badge {{ $registroComportamento ? 'badge-success' : 'badge-neutral' }}">{{ $registroComportamento ? 'Concedido' : 'Pendente' }}</span>
                            </div>
                            @if($registroComportamento)
                                <div style="font-size:12.5px;color:#5c6b61;margin-top:8px">
                                    📅 {{ optional($registroComportamento->concedido_em)->format('d/m/Y') }}
                                    @if($registroComportamento->usuario)
                                        <br>👤 {{ $registroComportamento->usuario->name }}
                                    @endif
                                </div>
                                @if($registroComportamento->observacao)
                                    <div style="font-size:12.5px;color:#32415b;margin-top:6px">{{ $registroComportamento->observacao }}</div>
                                @endif
                                @if(auth()->user()?->isAdmin())
                                    <form method="POST" action="{{ route('alunos.graus-especiais.destroy', [$aluno, $registroComportamento]) }}" style="margin-top:10px" onsubmit="return confirm('Remover este grau de comportamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-soft btn-sm">Remover</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted" style="margin-bottom:16px">Nenhum critério de grau de comportamento ativo cadastrado em Parâmetros.</p>
            @endif

            @if($outrosRegistrosComportamento->count() > 0)
                <div style="margin-bottom:16px">
                    <strong style="display:block;font-size:13px;color:#32415b;margin-bottom:8px">Outros graus concedidos</strong>
                    <div class="special-grid">
                        @foreach($outrosRegistrosComportamento as $registroComportamento)
                            <div class="special-item" style="--cor: {{ $registroComportamento->cor }};">
                                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                                    <span style="width:22px;height:22px;border-radius:50%;background:{{ $registroComportamento->cor }};border:2px solid #fff;box-shadow:0 0 0 1px #d7e1d6;flex-shrink:0"></span>
                                    <strong style="color:#1a221c">{{ $registroComportamento->nome_criterio }}</strong>
                                </div>
                                <div style="font-size:12.5px;color:#5c6b61">
                                    📅 {{ optional($registroComportamento->concedido_em)->format('d/m/Y') }}
                                    @if($registroComportamento->usuario)
                                        <br>👤 {{ $registroComportamento->usuario->name }}
                                    @endif
                                </div>
                                @if($registroComportamento->observacao)
                                    <div style="font-size:12.5px;color:#32415b;margin-top:6px">{{ $registroComportamento->observacao }}</div>
                                @endif
                                @if(auth()->user()?->isAdmin())
                                    <form method="POST" action="{{ route('alunos.graus-especiais.destroy', [$aluno, $registroComportamento]) }}" style="margin-top:10px" onsubmit="return confirm('Remover este grau de comportamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-soft btn-sm">Remover</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!$alunoViewOnly && (auth()->user()?->isAdmin() || auth()->user()?->isProfessor()))
                @if($criteriosDisponiveis->count() > 0)
                    <form method="POST" action="{{ route('alunos.graus-especiais.store', $aluno) }}" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Grau de comportamento</label>
                            <select name="criterio_id" class="form-select" required>
                                <option value="">Selecione...</option>
                                @foreach($criteriosDisponiveis as $criterioDisponivel)
                                    <option value="{{ $criterioDisponivel->id }}" @selected(old('criterio_id') == $criterioDisponivel->id)>{{ $criterioDisponivel->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Data da conquista</label>
                            <input type="date" name="concedido_em" class="form-control" value="{{ old('concedido_em', now()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary" style="width:100%">Registrar grau</button>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observação</label>
                            <textarea name="observacao" class="form-control" rows="2" placeholder="Opcional: ex. comportamento, presença/notas na escola, bons hábitos...">{{ old('observacao') }}</textarea>
                        </div>
                    </form>
                @else
                    <p class="text-muted" style="margin:0">Todos os graus de comportamento ativos já foram concedidos a este aluno.</p>
                @endif
            @endif
        </div>
    </div>
    @endif


@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<div class="card mb-4">
    <div class="card-header">Registrar Graduação</div>
    <div class="card-body">
        <form method="POST" action="{{ route('alunos.graduacao.store', $aluno) }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Nova faixa</label>
                <select name="faixa_nova" class="form-select" required>
                    @include('partials.faixa-options', ['selected' => old('faixa_nova', $aluno->faixa)])
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Novo grau</label>
                <select name="grau_novo" class="form-select" required>
                    @for($g = 0; $g <= $grauOpcoesMax; $g++)
                        <option value="{{ $g }}" @selected((int) old('grau_novo', $aluno->grau) === $g)>{{ $g }}º</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Data da graduação</label>
                <input type="date" name="graduado_em" class="form-control" value="{{ old('graduado_em', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary" style="width:100%">Registrar graduação</button>
            </div>
            <div class="col-12">
                <label class="form-label">Observação</label>
                <textarea name="observacao" class="form-control" rows="2" placeholder="Opcional: detalhe da graduação, evento, exame, etc.">{{ old('observacao') }}</textarea>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">Histórico de Graduações</div>
    <div class="card-body">
        @if($aluno->graduacoes->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Data</th>
                        <th>De</th>
                        <th>Para</th>
                        @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                            <th>Registrado por</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($aluno->graduacoes as $graduacao)
                        <tr>
                            <td><strong>{{ optional($graduacao->graduado_em)->format('d/m/Y') }}</strong></td>
                            <td>{{ \App\Support\GraduacaoFaixas::nome($graduacao->faixa_anterior) }} / {{ $graduacao->grau_anterior }}</td>
                            <td>🥋 {{ \App\Support\GraduacaoFaixas::nome($graduacao->faixa_nova) }} / {{ $graduacao->grau_novo }}</td>
                            @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                                <td style="font-size:12px">{{ $graduacao->usuario?->name ?: '-' }}</td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center;padding:24px;color:#8a9b8d">Nenhuma graduação registrada ainda. Comece sua jornada! 🥋</div>
        @endif
    </div>
</div>



@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<div class="card mb-4">
    <div class="card-header">Registrar Pagamento da Mensalidade</div>
    <div class="card-body">
        <form method="POST" action="{{ route('alunos.mensalidade.store', $aluno) }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label class="form-label">Mês de referência</label>
                <input type="month" name="referencia_mes" class="form-control" value="{{ old('referencia_mes', now()->format('Y-m')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Data do pagamento</label>
                <input type="date" name="pago_em" class="form-control" value="{{ old('pago_em', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Valor</label>
                <input type="number" name="valor" step="0.01" min="0" class="form-control" value="{{ old('valor', $aluno->valor_mensalidade) }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary" style="width:100%">Registrar pagamento</button>
            </div>
            <div class="col-12">
                <label class="form-label">Observação</label>
                <textarea name="observacao" class="form-control" rows="2" placeholder="Opcional: PIX, dinheiro, cartão, desconto, etc.">{{ old('observacao') }}</textarea>
            </div>
        </form>
    </div>
</div>
@endif
<div class="card mb-4">
    <div class="card-header">Histórico de Mensalidades</div>
    <div class="card-body">
        @if($aluno->mensalidades->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Referência</th>
                        <th>Vencimento</th>
                        <th>Pago em</th>
                        <th>Valor</th>
                        @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                            <th>Registrado por</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($aluno->mensalidades->take(6) as $mensalidade)
                        <tr>
                            <td>{{ optional($mensalidade->referencia_mes)->format('m/Y') }}</td>
                            <td>{{ optional($mensalidade->vencimento_em)->format('d/m/Y') }}</td>
                            <td>
                                @if($mensalidade->pago_em)
                                    <span style="color:#48a868;font-weight:700">{{ optional($mensalidade->pago_em)->format('d/m/Y') }}</span>
                                @else
                                    <span style="color:#c7515b">Não pago</span>
                                @endif
                            </td>
                            <td>R$ {{ number_format((float) $mensalidade->valor, 2, ',', '.') }}</td>
                            @if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
                                <td style="font-size:12px">{{ $mensalidade->usuario?->name ?: '-' }}</td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center;padding:24px;color:#8a9b8d">Nenhuma mensalidade registrada ainda.</div>
        @endif
    </div>
</div>


@if($aluno->tem_responsavel)
<div class="card mb-4">
    <div class="card-header">Informações do Responsável</div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Nome</strong>{{ $aluno->responsavel_nome }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">CPF</strong>{{ $aluno->responsavel_cpf }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Telefone</strong>{{ $aluno->responsavel_telefone }}</div>
            <div><strong style="display:block;margin-bottom:4px;color:#243126">Telefone 2</strong>{{ $aluno->responsavel_telefone2 ?: '-' }}</div>
        </div>
    </div>
</div>
@endif

@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px">
        <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
@endif
</div>
@endsection

@section('page_scripts')
@if(auth()->user()?->isAluno())
<script>
    (function () {
        const box = document.getElementById('minha-presenca-container');
        if (!box) {
            return;
        }
        const url = box.dataset.statusUrl;
        let lastKey = box.dataset.chave || '';
        let busy = false;

        function atualizar() {
            if (document.hidden || busy) {
                return;
            }
            busy = true;
            fetch(url, {
                headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                credentials: 'same-origin'
            })
                .then(function (resp) { return resp.ok ? resp.json() : null; })
                .then(function (data) {
                    busy = false;
                    if (!data || !data.chave || data.chave === lastKey) {
                        return;
                    }
                    lastKey = data.chave;
                    box.innerHTML = data.html;
                    box.classList.remove('presenca-flash');
                    void box.offsetWidth;
                    box.classList.add('presenca-flash');
                })
                .catch(function () { busy = false; });
        }

        setInterval(atualizar, 10000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                atualizar();
            }
        });
    })();
</script>
@endif
<script>
    (function () {
        const root = document.querySelector('[data-galeria-carrossel]');
        if (!root) {
            return;
        }
        const viewport = root.querySelector('[data-galeria-viewport]');
        const trilha = root.querySelector('[data-galeria-trilha]');
        const slides = Array.from(root.querySelectorAll('[data-galeria-slide]'));
        const thumbs = Array.from(root.querySelectorAll('[data-galeria-thumb]'));
        const contador = root.querySelector('[data-galeria-contador]');
        const rodape = root.querySelector('[data-galeria-rodape]');
        const vazio = root.querySelector('[data-galeria-vazio]');
        const btnPrev = root.querySelector('[data-galeria-prev]');
        const btnNext = root.querySelector('[data-galeria-next]');
        const botoesFiltro = Array.from(document.querySelectorAll('.galeria-filtro'));
        if (!slides.length) {
            return;
        }

        let filtroAtual = 'todas';
        let posicao = 0;
        let visiveis = [];

        function correspondeFiltro(slide) {
            const ehHoje = slide.getAttribute('data-hoje') === '1';
            if (filtroAtual === 'hoje') {
                return ehHoje;
            }
            if (filtroAtual === 'anteriores') {
                return !ehHoje;
            }
            return true;
        }

        function aplicarFiltro() {
            visiveis = [];
            slides.forEach(function (slide, index) {
                const mostrar = correspondeFiltro(slide);
                slide.classList.toggle('is-hidden', !mostrar);
                const thumb = thumbs[index];
                if (thumb) {
                    thumb.classList.toggle('is-hidden', !mostrar);
                }
                if (mostrar) {
                    visiveis.push(index);
                }
            });
            posicao = 0;
            const semFotos = visiveis.length === 0;
            if (viewport) {
                viewport.style.display = semFotos ? 'none' : '';
            }
            if (rodape) {
                rodape.style.display = semFotos ? 'none' : '';
            }
            if (vazio) {
                vazio.style.display = semFotos ? '' : 'none';
            }
            renderizar();
        }

        function renderizar() {
            if (!visiveis.length) {
                return;
            }
            if (posicao < 0) {
                posicao = visiveis.length - 1;
            }
            if (posicao >= visiveis.length) {
                posicao = 0;
            }
            const slideIndice = visiveis[posicao];
            if (trilha) {
                trilha.style.transform = 'translateX(-' + (slideIndice * 100) + '%)';
            }
            if (contador) {
                contador.textContent = (posicao + 1) + ' / ' + visiveis.length;
            }
            thumbs.forEach(function (thumb, index) {
                const ativo = index === slideIndice;
                thumb.classList.toggle('is-active', ativo);
                if (ativo && thumb.scrollIntoView) {
                    thumb.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                }
            });
        }

        function irPara(delta) {
            if (!visiveis.length) {
                return;
            }
            posicao += delta;
            renderizar();
        }

        if (btnPrev) {
            btnPrev.addEventListener('click', function () {
                irPara(-1);
            });
        }
        if (btnNext) {
            btnNext.addEventListener('click', function () {
                irPara(1);
            });
        }

        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                const slideIndice = parseInt(thumb.getAttribute('data-galeria-thumb'), 10);
                const pos = visiveis.indexOf(slideIndice);
                if (pos !== -1) {
                    posicao = pos;
                    renderizar();
                }
            });
        });

        botoesFiltro.forEach(function (botao) {
            botao.addEventListener('click', function () {
                filtroAtual = botao.getAttribute('data-filtro') || 'todas';
                botoesFiltro.forEach(function (outro) {
                    outro.classList.toggle('is-active', outro === botao);
                });
                aplicarFiltro();
            });
        });

        document.addEventListener('keydown', function (ev) {
            if (ev.key !== 'ArrowLeft' && ev.key !== 'ArrowRight') {
                return;
            }
            const alvo = ev.target;
            if (alvo && (alvo.tagName === 'INPUT' || alvo.tagName === 'TEXTAREA' || alvo.tagName === 'SELECT')) {
                return;
            }
            if (ev.key === 'ArrowLeft') {
                irPara(-1);
            } else {
                irPara(1);
            }
        });

        let toqueX = null;
        if (viewport) {
            viewport.addEventListener('touchstart', function (ev) {
                toqueX = ev.changedTouches && ev.changedTouches.length ? ev.changedTouches[0].clientX : null;
            }, { passive: true });
            viewport.addEventListener('touchend', function (ev) {
                if (toqueX === null) {
                    return;
                }
                const fimX = ev.changedTouches && ev.changedTouches.length ? ev.changedTouches[0].clientX : toqueX;
                const delta = fimX - toqueX;
                toqueX = null;
                if (Math.abs(delta) > 40) {
                    irPara(delta < 0 ? 1 : -1);
                }
            }, { passive: true });
        }

        aplicarFiltro();
    })();
</script>
@if(auth()->user()?->isAdmin() || auth()->user()?->isProfessor())
<script src="{{ asset('js/reconhecimento-facial.js') }}"></script>
<script>
    (function () {
        const form = document.getElementById('reconhecimento-face-form');
        if (!form) {
            return;
        }
        const input = document.getElementById('reconhecimento-face-foto');
        const hidden = document.getElementById('reconhecimento-face-descriptor');
        const status = document.getElementById('reconhecimento-face-status');
        const btn = document.getElementById('reconhecimento-face-submit');
        let enviando = false;

        if (input) {
            input.addEventListener('change', function () {
                if (hidden) {
                    hidden.value = '';
                }
                if (status) {
                    status.textContent = input.files && input.files[0]
                        ? 'Foto selecionada. O rosto será analisado ao salvar.'
                        : '';
                }
            });
        }

        form.addEventListener('submit', async function (ev) {
            if (enviando) {
                ev.preventDefault();
                return;
            }
            if (!input || !input.files || !input.files[0]) {
                return;
            }
            if (!window.AvanteFace) {
                ev.preventDefault();
                if (status) {
                    status.textContent = 'Biblioteca de reconhecimento indisponível. Recarregue a página e tente novamente.';
                }
                return;
            }
            ev.preventDefault();
            enviando = true;
            if (btn) {
                btn.disabled = true;
            }
            if (status) {
                status.textContent = 'Carregando reconhecimento facial...';
            }
            try {
                const descritores = await window.AvanteFace.detectarDescritores(input.files[0]);
                if (!descritores || descritores.length === 0) {
                    throw new Error('Nenhum rosto detectado. Use uma foto nítida e frontal do aluno.');
                }
                if (descritores.length > 1) {
                    throw new Error('Mais de um rosto detectado. Envie uma foto apenas do aluno.');
                }
                hidden.value = JSON.stringify(descritores[0]);
                if (status) {
                    status.textContent = 'Rosto encontrado. Salvando...';
                }
                form.submit();
            } catch (e) {
                enviando = false;
                if (btn) {
                    btn.disabled = false;
                }
                if (status) {
                    status.textContent = e && e.message ? e.message : 'Não foi possível analisar a foto. Tente novamente.';
                }
            }
        });
    })();
</script>
@endif
@endsection
