@extends('layouts.app')

@section('content')
@section('page_styles')
<style>
    body{background:#0f1511}
    nav{display:none}
    main{max-width:none;padding:0}
    .login-shell{min-height:100vh;display:grid;grid-template-columns:minmax(320px,1.05fr) minmax(360px,0.95fr);background:#0f1511}
    .login-visual{position:relative;overflow:hidden;min-height:100vh;background:url('/images/back.jpeg') center center / cover no-repeat}
    .login-visual::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(15,21,17,.78) 0%,rgba(47,107,50,.46) 52%,rgba(126,29,61,.42) 100%)}
    .login-visual::after{content:'';position:absolute;inset:auto -80px -100px auto;width:340px;height:340px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.16) 0%,rgba(255,255,255,0) 72%)}
    .login-hero{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:flex-end;min-height:100vh;padding:42px;color:#fff}
    .login-hero__badge{display:inline-flex;width:max-content;padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.12);backdrop-filter:blur(8px);font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
    .login-hero h1{margin:14px 0 12px;font-size:clamp(34px,5vw,58px);line-height:0.95;color:#fff;max-width:560px}
    .login-hero p{max-width:520px;color:rgba(255,255,255,.84);font-size:16px;line-height:1.7}
    .login-panel{display:flex;align-items:center;justify-content:center;padding:34px;background:linear-gradient(180deg,#f8faf7 0%,#edf2ee 100%)}
    .login-card{width:100%;max-width:460px;background:rgba(255,255,255,.92);backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.55);border-radius:28px;box-shadow:0 24px 60px rgba(15,21,17,.18);padding:30px}
    .login-brand{display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:24px}
    .login-brand img{width:96px;height:96px;object-fit:contain;filter:drop-shadow(0 10px 20px rgba(15,21,17,.18))}
    .login-brand h2{margin:12px 0 4px;font-size:24px;color:#1d281f}
    .login-brand p{margin:0;color:#6a7a6d;font-size:13px}
    .login-fields{display:grid;gap:14px}
    .login-fields label{display:block;margin-bottom:8px;font-weight:700;color:#243126}
    .login-fields input{width:100%;padding:13px 14px;border-radius:14px;border:1px solid #d7e1d6;background:#fff}
    .login-fields input:focus{border-color:#2f6b32;box-shadow:0 0 0 4px rgba(47,107,50,.11)}
    .login-error{background:#fff3f4;color:#8d2136;padding:12px 14px;border-radius:14px;border:1px solid #f0c8d1;margin-bottom:16px}
    .login-success{background:#effaf1;color:#1f5e2b;padding:12px 14px;border-radius:14px;border:1px solid #bfe5c5;margin-bottom:16px;line-height:1.5;font-size:14px}
    .login-submit{width:100%;padding:13px 16px;border-radius:14px;background:linear-gradient(135deg,#2f6b32 0%,#7e1d3d 100%);color:#fff;border:none;font-weight:800;letter-spacing:.02em;box-shadow:0 14px 26px rgba(47,107,50,.18)}
    .login-submit:hover{transform:translateY(-1px);box-shadow:0 16px 28px rgba(126,29,61,.22)}
    .login-hint{margin-top:18px;padding:16px;border-radius:18px;background:#f4f7f3;border:1px solid #dde6db}
    .login-hint p{margin:0;color:#5e6b60;font-size:13px;line-height:1.55}
    .login-hint p + p{margin-top:6px}
    @media (max-width: 980px){
        .login-shell{grid-template-columns:1fr}
        .login-visual{min-height:240px}
        .login-hero{min-height:240px;padding:24px}
        .login-panel{padding:18px 16px 26px}
    }
    @media (max-width: 640px){
        .login-visual{min-height:190px}
        .login-hero{min-height:190px;padding:18px 16px}
        .login-hero h1{font-size:28px}
        .login-hero p{font-size:13.5px;line-height:1.5}
        .login-hero__badge{padding:6px 10px;font-size:10.5px}
        .login-panel{padding:14px 12px 22px}
        .login-card{padding:20px 16px;border-radius:22px}
        .login-brand img{width:72px;height:72px}
        .login-brand h2{font-size:21px}
        .login-fields input{font-size:16px}
        .login-submit{min-height:48px}
    }
</style>
@endsection

<div class="login-shell">
    <section class="login-visual">
        <div class="login-hero">
            <span class="login-hero__badge">Avante Brazilian Jiu Jitsu</span>
            <h1>Disciplina no tatame. Controle na gestão.</h1>
            <p>Gerencie alunos, professores e filiais com a mesma organização e consistência que define a Avante dentro e fora do treino.</p>
        </div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <div class="login-brand">
                <img src="/images/avante.jpeg" alt="Avante">
                <h2>Avante</h2>
                <p>Sistema de Gestão Multi-Filial</p>
            </div>

            @if(session('success'))
                <div class="login-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(!empty($errors) && $errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.perform') }}" class="login-fields">
                @csrf
                <div>
                    <label>CPF do aluno ou do responsável</label>
                    <input type="text" name="login" required value="{{ old('login') }}" placeholder="Digite o CPF">
                </div>
                <div>
                    <label>Senha</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="login-submit">Entrar</button>
            </form> 

            <div class="login-hint">
                <p>Use o CPF cadastrado no aluno. Quando o aluno não tiver CPF próprio, o acesso será pelo CPF do responsável.</p>
                <p>A senha é a que foi criada no cadastro.</p>
            </div>
        </div>
    </section>
</div>
@endsection
