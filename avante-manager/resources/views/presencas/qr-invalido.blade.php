@extends('layouts.app')

@section('page_styles')
@include('partials.dashboard-styles')
@endsection

@section('content')
<div style="max-width:580px;margin:40px auto 0;text-align:center">
    <div class="card">
        <div class="card-body" style="padding:32px">
            <div style="font-size:44px;line-height:1">📷</div>
            <h1 style="font-size:24px;margin:12px 0 8px">QR Code inválido</h1>
            <p class="text-muted" style="margin:0;line-height:1.6">
                {{ $motivo ?? 'Não foi possível identificar esta lista de presença.' }}
                Peça ao professor para gerar e exibir um novo QR Code.
            </p>
            <div style="margin-top:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir para o painel</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Entrar</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
