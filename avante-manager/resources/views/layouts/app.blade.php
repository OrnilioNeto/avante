<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Avante Jiu-Jitsu Manager</title>
    <style>
        :root{--bg:#0f1511;--panel:#ffffff;--panel-soft:#f8faf7;--text:#1a221c;--muted:#5c6b61;--line:#dde5dc;--brand:#2f6b32;--brand-strong:#255a29;--brand-2:#7e1d3d;--brand-3:#1b1f1c;--success:#2f6b32;--danger:#c4474c;--warning:#9b7a2f;--shadow:0 16px 40px rgba(15,21,17,.10);--shadow-soft:0 8px 24px rgba(15,21,17,.07);--radius:18px}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',system-ui,-apple-system,BlinkMacSystemFont,sans-serif;background:radial-gradient(circle at top left,rgba(47,107,50,.08),transparent 30%),linear-gradient(180deg,#eff4ef 0%,#f8faf7 34%,#edf2ee 100%);color:var(--text);min-height:100vh;line-height:1.45;-webkit-font-smoothing:antialiased;overflow-x:hidden}
        nav{background:linear-gradient(100deg,#0f1511 0%,#1f2d23 55%,#6f1a36 100%);color:white;padding:12px 22px;display:flex;gap:8px;align-items:center;box-shadow:0 10px 30px rgba(15,21,17,.24);position:sticky;top:0;z-index:20;border-bottom:1px solid rgba(255,255,255,.08)}
        .brand{display:flex;gap:10px;align-items:center;margin-right:6px;flex-shrink:0}
        .brand img{width:34px;height:34px;object-fit:cover;border-radius:10px;filter:drop-shadow(0 4px 10px rgba(0,0,0,.25))}
        .brand strong{font-size:17px;letter-spacing:-.01em}
        .nav-links{display:flex;align-items:center;gap:4px;flex-wrap:wrap;min-width:0}
        .nav-user{display:flex;align-items:center;gap:8px;min-width:0}
        .user-chip{display:flex;align-items:center;gap:10px;color:#fff;margin-left:6px;font-size:14px;min-width:0}
        .user-chip__avatar{width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.35);background:#edf2ee;box-shadow:0 6px 18px rgba(0,0,0,.18);flex-shrink:0}
        .user-chip__avatar--fallback{display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#1a221c;background:linear-gradient(135deg,#edf4ed 0%,#fff 100%)}
        .user-chip__info{display:flex;flex-direction:column;gap:2px;line-height:1.15;min-width:0}
        .user-chip__name{font-weight:700;white-space:nowrap}
        .user-chip__unit{font-size:11px;font-weight:600;color:rgba(255,255,255,.68);white-space:nowrap;max-width:240px;overflow:hidden;text-overflow:ellipsis}
        nav a{color:rgba(255,255,255,.86);text-decoration:none;padding:8px 12px;border-radius:10px;transition:all 0.18s;font-weight:600;font-size:13.5px;white-space:nowrap}
        nav a:hover{background:rgba(255,255,255,.10);color:#fff}
        nav a.active{background:rgba(255,255,255,.16);color:#fff;box-shadow:inset 0 0 0 1px rgba(255,255,255,.10)}
        .spacer{flex:1}
        main{padding:28px 22px 48px;max-width:1320px;margin:0 auto;min-width:0}
        h1,h2,h3{color:var(--text);margin-bottom:15px;letter-spacing:-0.02em;line-height:1.2}
        h1{font-size:clamp(24px,3vw,32px);margin-bottom:0}
        a{color:var(--brand)}
        p{line-height:1.55}

        /* Botões */
        button,.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:10px 16px;border-radius:12px;border:1px solid transparent;font-family:inherit;font-size:14px;font-weight:700;line-height:1.1;text-decoration:none;cursor:pointer;transition:transform .16s ease,box-shadow .16s ease,background .16s ease,border-color .16s ease,color .16s ease,filter .16s ease;white-space:nowrap;box-shadow:none;color:#fff;background:linear-gradient(135deg,var(--brand) 0%,var(--brand-2) 100%)}
        button:hover,.btn:hover{transform:translateY(-1px);box-shadow:0 10px 20px rgba(47,107,50,.18);filter:brightness(1.02);color:#fff}
        button:active,.btn:active{transform:translateY(0)}
        button:focus-visible,.btn:focus-visible{outline:3px solid rgba(47,107,50,.25);outline-offset:2px}
        .btn-primary{background:linear-gradient(135deg,var(--brand) 0%,var(--brand-2) 100%);color:#fff;border-color:transparent;box-shadow:0 10px 20px rgba(47,107,50,.16)}
        .btn-primary:hover{box-shadow:0 12px 24px rgba(126,29,61,.20);color:#fff}
        .btn-secondary,.btn-default,.btn-outline-secondary{background:#fff;color:var(--text);border-color:#d5dfd5;box-shadow:0 1px 2px rgba(15,21,17,.04)}
        .btn-secondary:hover,.btn-default:hover,.btn-outline-secondary:hover{background:#f4f8f4;color:var(--text);border-color:#c4d3c5;box-shadow:0 4px 10px rgba(15,21,17,.06)}
        .btn-outline-primary{background:#f2f8f2;color:var(--brand);border-color:#cfe1d0}
        .btn-outline-primary:hover{background:#e6f2e7;color:var(--brand-strong);border-color:#b9d4bb;box-shadow:0 4px 10px rgba(47,107,50,.08)}
        .btn-danger{background:linear-gradient(135deg,#b73c4a 0%,#7e1d3d 100%);color:#fff;border-color:transparent}
        .btn-danger:hover{box-shadow:0 10px 20px rgba(126,29,61,.20);color:#fff}
        .btn-outline-danger,.btn-danger-soft{background:#fff;color:var(--brand-2);border-color:rgba(126,29,61,.22);box-shadow:none}
        .btn-outline-danger:hover,.btn-danger-soft:hover{background:#fcf2f5;color:#6d1734;border-color:rgba(126,29,61,.35);box-shadow:0 4px 10px rgba(126,29,61,.08)}
        .btn-sm{min-height:34px;padding:7px 12px;font-size:12.5px;border-radius:10px;gap:6px}
        .btn-lg{min-height:50px;padding:12px 20px;font-size:15px;border-radius:14px}
        .btn-block{width:100%}

        /* Formulários */
        input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),textarea,select{width:100%;min-height:44px;padding:11px 13px;border:1px solid #d5dfd5;border-radius:12px;font-size:14px;background:#fff;color:var(--text);box-shadow:inset 0 1px 2px rgba(15,21,17,.02);transition:border-color .18s,box-shadow .18s}
        input[type="file"]{width:100%;padding:8px 10px;border:1px dashed #cbd8cb;border-radius:12px;background:#f8faf7;font-size:13px}
        input:focus,textarea:focus,select:focus{outline:none;border-color:var(--brand);box-shadow:0 0 0 4px rgba(47,107,50,.11)}
        input[type="checkbox"]{width:16px;height:16px;accent-color:var(--brand);cursor:pointer}
        .form-label{display:block;margin-bottom:7px;font-size:13px;font-weight:700;color:#32415b}
        .form-control,.form-select{width:100%}
        .form-card{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;background:#fff;padding:24px;border-radius:20px;border:1px solid rgba(220,228,242,.9);box-shadow:var(--shadow);min-width:0}
        .form-card label{display:block;margin-bottom:7px;font-size:13px;font-weight:700;color:#32415b}
        .form-card input[type="checkbox"]+*{margin-left:2px}
        .form-card .form-actions{grid-column:1/-1;display:flex;gap:10px;justify-content:flex-end;align-items:center;flex-wrap:wrap;padding-top:14px;border-top:1px solid #edf2ed}
        .form-card small{display:block;margin-top:6px;color:var(--muted);font-size:12px;line-height:1.4}

        /* Cabeçalho de páginas */
        .page-header{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;flex-wrap:wrap;margin-bottom:22px}
        .page-header h1{margin:0}
        .page-eyebrow{display:inline-flex;align-items:center;gap:8px;margin-bottom:10px;padding:6px 11px;border-radius:999px;background:#e9f2e9;color:var(--brand-strong);font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
        .page-subtitle{margin:8px 0 0;color:var(--muted);font-size:14px;line-height:1.55;max-width:70ch}
        .page-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}

        /* Estrutura */
        .card{background:var(--panel);border:1px solid rgba(220,228,242,.9);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;min-width:0}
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
        .d-grid{display:grid}
        .align-items-end{align-items:end}
        .justify-content-md-end{justify-content:end}
        .table-responsive{overflow-x:auto;overflow-y:hidden;border-radius:var(--radius);-webkit-overflow-scrolling:touch}
        .card .table-responsive{border-radius:0}

        /* Tabelas */
        table{width:100%;border-collapse:separate;border-spacing:0;background:white;border-radius:18px;overflow:hidden;box-shadow:var(--shadow-soft)}
        .card table{box-shadow:none;border-radius:0}
        .table{width:100%;margin-bottom:0;min-width:680px}
        .table th{background:#f6f9f6;color:#4d5e51;padding:12px 14px;text-align:left;font-weight:800;font-size:12px;letter-spacing:.04em;text-transform:uppercase;border-bottom:1px solid #e5ede5;white-space:nowrap}
        .table td{padding:14px;border-bottom:1px solid #eef3ee;vertical-align:middle;color:#243126;font-size:14px}
        .table tbody tr:last-child td{border-bottom:none}
        .table tbody tr:hover td{background:#f9fbf9}
        .table-actions{display:flex;flex-wrap:nowrap;gap:8px;align-items:center;white-space:nowrap}
        .table-actions form{display:inline-flex;margin:0}

        /* Alertas e badges */
        .alert{padding:14px 16px;border-radius:14px;background:#eef5ee;border:1px solid #d9e6d8;color:#27402b;font-size:14px;line-height:1.5}
        .alert-success{background:#effaf1;border-color:#bfe5c5;color:#1f5e2b}
        .alert-danger{background:#fff1f3;border-color:#f2c4cb;color:#8d2136}
        .alert-info{background:#eef5ff;border-color:#d6e4fb;color:#23406a}
        .badge{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:999px;background:#eef4ee;color:#27402b;font-weight:700;font-size:12px;line-height:1;white-space:nowrap}
        .badge-success{background:#e8f5ea;color:#25642b}
        .badge-danger{background:#fdeff1;color:#a32f3f}
        .badge-warning{background:#fff5e2;color:#8a6418}
        .badge-neutral{background:#eef2f3;color:#56656b}

        @media (max-width: 980px){
            .col-md-6,.col-md-4,.col-md-3,.col-md-2{grid-column:1/-1}
            .form-card{grid-template-columns:1fr;padding:18px}
            .form-card .form-actions{justify-content:stretch}
            .form-card .form-actions .btn,.form-card .form-actions button{flex:1}
            nav{flex-wrap:wrap;position:sticky;top:0;padding:10px 14px;gap:8px}
            .brand{margin-right:0}
            .spacer{display:none}
            .nav-user{margin-left:auto;gap:6px}
            .nav-links{order:3;width:100%;flex-wrap:nowrap;overflow-x:auto;gap:6px;padding:2px 0;scrollbar-width:none;-webkit-overflow-scrolling:touch}
            .nav-links::-webkit-scrollbar{display:none}
            .nav-links a{flex:0 0 auto;padding:7px 11px;font-size:12.5px;border-radius:999px;background:rgba(255,255,255,.07)}
            .user-chip{margin-left:0;font-size:12.5px;gap:8px}
            .user-chip__avatar{width:28px;height:28px}
            .user-chip__unit{max-width:130px;font-size:10.5px}
            .nav-user .btn-sm{min-height:32px;padding:6px 10px;font-size:11.5px;border-radius:9px}
            main{padding:18px 16px 32px}
            .page-header{align-items:flex-start;margin-bottom:18px}
            .page-actions{width:100%}
            .page-actions .btn{flex:1}
            .card-body{padding:18px}
            .card-header{padding:16px 18px}
        }
        @media (max-width: 640px){
            main{padding:14px 12px 28px}
            .card{border-radius:16px}
            .card-body{padding:16px}
            .card-header{padding:14px 16px;font-size:15px}
            .page-eyebrow{margin-bottom:8px}
            .page-header h1{font-size:26px}
            .page-subtitle{font-size:13px}
            .form-card{padding:16px;gap:14px;border-radius:16px}
            .form-card .form-actions{flex-direction:column-reverse}
            .form-card .form-actions .btn,.form-card .form-actions button{width:100%}
            .form-card > div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr !important}
            input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),textarea,select{font-size:16px}
            .btn,button{min-height:44px}
            .btn-sm{min-height:36px}
            .table th,.table td{padding:11px 12px;font-size:13px}
            .table{min-width:640px}
            .alert{font-size:13px;padding:12px 14px}
            .brand strong{font-size:15px}
            .brand img{width:30px;height:30px}
            .user-chip__name{max-width:110px;overflow:hidden;text-overflow:ellipsis}
            .user-chip__unit{max-width:110px}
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
        <div class="nav-links">
            @auth
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Painel</a>
            @endauth
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('parametros.index') }}" class="{{ request()->routeIs('parametros.*') ? 'active' : '' }}">Parâmetros</a>
                    <a href="{{ route('filials.index') }}" class="{{ request()->routeIs('filials.*') ? 'active' : '' }}">Filiais</a>
                    <a href="{{ route('professors.index') }}" class="{{ request()->routeIs('professors.*') ? 'active' : '' }}">Professores</a>
                @endif
                @if(auth()->user()->isAdmin() || auth()->user()->isProfessor())
                    <a href="{{ route('presencas.index') }}" class="{{ request()->routeIs('presencas.*') ? 'active' : '' }}">Presenças</a>
                    <a href="{{ route('galeria.index') }}" class="{{ request()->routeIs('galeria.*') ? 'active' : '' }}">Galeria</a>
                    <a href="{{ route('convites.index') }}" class="{{ request()->routeIs('convites.*') ? 'active' : '' }}">Convites</a>
                    <a href="{{ route('alunos.index') }}" class="{{ request()->routeIs('alunos.*') ? 'active' : '' }}">Alunos</a>
                @endif
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
        <div class="spacer"></div>
        @auth
            <div class="nav-user">
                <div class="user-chip">
                    @php($avatar = auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : null)
                    @if($avatar)
                        <img src="{{ $avatar }}" alt="Foto de perfil" class="user-chip__avatar">
                    @else
                        <div class="user-chip__avatar user-chip__avatar--fallback">{{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                    @endif
                    @php($unidadeUsuario = auth()->user()->unidadeNomes())
                    <div class="user-chip__info">
                        <span class="user-chip__name">{{ auth()->user()->name }}</span>
                        @if($unidadeUsuario !== '')
                            <span class="user-chip__unit" title="Unidade: {{ $unidadeUsuario }}">Unidade: {{ $unidadeUsuario }}</span>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        @endauth
    </nav>
    @endunless

    <main>
        @yield('content')
    </main>
    @yield('page_scripts')
</body>
</html>
