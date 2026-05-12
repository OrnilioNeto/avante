<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Avante Jiu-Jitsu Manager</title>
    <style>
        :root{--bg:#0f1511;--panel:#ffffff;--panel-soft:#f8faf7;--text:#1a221c;--muted:#5c6b61;--line:#dde5dc;--brand:#2f6b32;--brand-2:#7e1d3d;--brand-3:#1b1f1c;--success:#2f6b32;--danger:#c4474c;--warning:#9b7a2f;--shadow:0 16px 40px rgba(15, 21, 17, .10);--shadow-soft:0 8px 24px rgba(15, 21, 17, .07);--radius:18px}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Arial,sans-serif;background:radial-gradient(circle at top left,rgba(47,107,50,.08),transparent 30%),linear-gradient(180deg,#eff4ef 0%,#f8faf7 34%,#edf2ee 100%);color:var(--text);min-height:100vh}
        nav{background:linear-gradient(90deg,#0f1511 0%,#223026 45%,#7e1d3d 100%);color:white;padding:14px 22px;display:flex;gap:12px;align-items:center;box-shadow:0 10px 30px rgba(15,21,17,.24);position:sticky;top:0;z-index:20;border-bottom:1px solid rgba(255,255,255,.08)}
        .brand{display:flex;gap:10px;align-items:center}
        .brand img{width:34px;height:34px;object-fit:cover;border-radius:10px;filter:drop-shadow(0 4px 10px rgba(0,0,0,.25))}
        .user-chip{display:flex;align-items:center;gap:10px;color:#fff;margin-left:12px}
        .user-chip__avatar{width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.35);background:#edf2ee;box-shadow:0 6px 18px rgba(0,0,0,.18)}
        .user-chip__avatar--fallback{display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#1a221c;background:linear-gradient(135deg,#edf4ed 0%,#fff 100%)}
        .user-chip__name{font-weight:700;white-space:nowrap}
        nav a{color:rgba(255,255,255,.92);text-decoration:none;padding:9px 13px;border-radius:999px;transition:all 0.18s;font-weight:600;font-size:14px}
        nav a:hover{background:rgba(255,255,255,.12);transform:translateY(-1px)}
        .spacer{flex:1}
        main{padding:28px 22px 40px;max-width:1320px;margin:0 auto}
        h1,h2,h3{color:var(--text);margin-bottom:15px;letter-spacing:-0.02em}
        button{background:linear-gradient(135deg,var(--brand) 0%,var(--brand-2) 100%);color:white;padding:10px 18px;border:none;border-radius:12px;cursor:pointer;font-weight:700;transition:all 0.2s;box-shadow:0 10px 20px rgba(47,107,50,.18)}
        button:hover{transform:translateY(-1px);box-shadow:0 12px 24px rgba(126,29,61,.20)}
        input,textarea,select{padding:11px 12px;border:1px solid var(--line);border-radius:12px;font-size:14px;background:#fff;color:var(--text);transition:border-color .18s,box-shadow .18s}
        input:focus,textarea:focus,select:focus{outline:none;border-color:var(--brand);box-shadow:0 0 0 4px rgba(47,107,50,.12)}
        table{width:100%;border-collapse:separate;border-spacing:0;background:white;border-radius:18px;overflow:hidden;box-shadow:var(--shadow-soft)}
        th{background:linear-gradient(180deg,#edf4ed 0%,#f7f1f4 100%);color:#243122;padding:14px;text-align:left;font-weight:700;border-bottom:1px solid var(--line)}
        td{padding:14px;border-bottom:1px solid #edf2f8;vertical-align:top}
        tr:hover td{background:#fbfdff}
        .card{background:var(--panel);border:1px solid rgba(220,228,242,.9);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden}
        .card-header{padding:18px 22px;border-bottom:1px solid var(--line);font-weight:700;background:linear-gradient(180deg,#ffffff 0%,#f8faf7 100%)}
        .card-body{padding:22px}
        .row{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:20px}
        .col-12{grid-column:1/-1}
        .col-md-6{grid-column:span 6}
        .col-md-4{grid-column:span 4}
        .col-md-3{grid-column:span 3}
        .col-md-2{grid-column:span 2}
        .d-flex{display:flex}
        .gap-2{gap:10px}
        .mb-0{margin-bottom:0}
        .mb-3{margin-bottom:12px}
        .mb-4{margin-bottom:20px}
        .mt-4{margin-top:20px}
        .h-100{height:100%}
        .text-muted{color:var(--muted)}
        .form-label{display:block;margin-bottom:7px;font-weight:600;color:#2c3950}
        .form-control,.form-select{width:100%}
        .d-grid{display:grid}
        .align-items-end{align-items:end}
        .justify-content-md-end{justify-content:end}
        .table-responsive{overflow:auto;border-radius:18px}
        .alert{padding:14px 16px;border-radius:14px;background:#eef5ee;border:1px solid #d9e6d8;color:#27402b}
        .badge{display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#edf4ed;color:#27402b;font-weight:600;font-size:12px}
        .btn-primary{background:linear-gradient(135deg,var(--brand) 0%,var(--brand-2) 100%)}
        .btn-danger{background:linear-gradient(135deg,#b73c4a 0%,#7e1d3d 100%)}
        .btn-outline-danger{background:#fff;color:#7e1d3d;border:1px solid rgba(126,29,61,.28);box-shadow:none}
        .btn-outline-danger:hover{background:#fcf2f5;box-shadow:none}
        .btn-danger-soft{background:#fff;color:#7e1d3d;border:1px solid rgba(126,29,61,.22);box-shadow:none}
        .btn-danger-soft:hover{background:#fcf2f5;transform:translateY(-1px)}
        @media (max-width: 980px){
            .col-md-6,.col-md-4,.col-md-3,.col-md-2{grid-column:1/-1}
            nav{flex-wrap:wrap;position:static}
            main{padding:18px}
        }
        @media (max-width: 640px){
            nav{padding:12px 14px}
            .brand{width:100%}
            .spacer{display:none}
        }
    </style>
    @yield('page_styles')
</head>
<body>
    @unless(request()->routeIs('login') || request()->routeIs('login.perform'))
    <nav>
        <div class="brand">
            <img src="/images/avante.jpeg" alt="Avante">
            <strong>Avante</strong>
        </div>
        @auth
            <a href="{{ route('dashboard') }}">Painel</a>
        @endauth
        <div class="spacer"></div>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('parametros.index') }}">Parâmetros</a>
                <a href="{{ route('filials.index') }}">Filiais</a>
                <a href="{{ route('professors.index') }}">Professores</a>
            @endif
            <a href="{{ route('convites.index') }}">Convites</a>
            <a href="{{ route('alunos.index') }}">Alunos</a>
            <div class="user-chip">
                @php($avatar = auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : null)
                @if($avatar)
                    <img src="{{ $avatar }}" alt="Foto de perfil" class="user-chip__avatar">
                @else
                    <div class="user-chip__avatar user-chip__avatar--fallback">{{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                @endif
                <span class="user-chip__name">{{ auth()->user()->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:12px">
                @csrf
                <button type="submit" class="btn-danger" style="padding:8px 12px">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </nav>
    @endunless

    <main>
        @yield('content')
    </main>
</body>
</html>
