<style>
    .dashboard-shell{display:grid;grid-template-columns:minmax(0,1fr);gap:22px;min-width:0}
    .dashboard-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
    .dashboard-hero{position:relative;overflow:hidden;border-radius:24px;padding:28px;background:linear-gradient(135deg,#111b14 0%,#223026 42%,#7e1d3d 100%);color:#fff;box-shadow:0 18px 46px rgba(15,21,17,.22);min-width:0}
    .dashboard-hero::before{content:'';position:absolute;inset:-40px -80px auto auto;width:240px;height:240px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18) 0%,rgba(255,255,255,0) 68%);pointer-events:none}
    .dashboard-hero::after{content:'';position:absolute;inset:auto auto -90px -60px;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.12) 0%,rgba(255,255,255,0) 70%);pointer-events:none}
    .dashboard-hero__grid{position:relative;z-index:1;display:grid;grid-template-columns:minmax(0,1.3fr) minmax(280px,.7fr);gap:20px;align-items:end}
    .dashboard-hero__grid > *{min-width:0}
    .dashboard-hero__eyebrow{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.12);backdrop-filter:blur(10px);font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
    .dashboard-hero h1{margin:12px 0 10px;font-size:34px;line-height:1.05;color:#fff}
    .dashboard-hero p{margin:0;color:rgba(255,255,255,.82);max-width:68ch;font-size:15px;line-height:1.6}
    .dashboard-hero__meta{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
    .hero-stat{background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.16);border-radius:18px;padding:14px 16px;backdrop-filter:blur(12px)}
    .hero-stat__label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.70)}
    .hero-stat__value{display:block;margin-top:8px;font-size:26px;font-weight:900;color:#fff}
    .hero-stat__hint{display:block;margin-top:4px;font-size:12px;color:rgba(255,255,255,.72)}
    .dashboard-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}
    .dashboard-actions a{display:inline-flex;align-items:center;justify-content:center;padding:11px 16px;border-radius:14px;text-decoration:none;font-weight:800;border:1px solid rgba(255,255,255,.18);transition:transform .18s,box-shadow .18s}
    .dashboard-actions a.primary{background:#fff;color:#1a221c;box-shadow:0 10px 20px rgba(0,0,0,.10)}
    .dashboard-actions a.secondary{background:rgba(255,255,255,.08);color:#fff}
    .dashboard-actions a:hover{transform:translateY(-1px)}
    .metric-card{position:relative;background:linear-gradient(180deg,#fff 0%,#f8faf7 100%);border:1px solid #dde5dc;border-radius:20px;padding:18px;box-shadow:0 10px 24px rgba(15,21,17,.06);overflow:hidden}
    .metric-card__label{font-size:12px;font-weight:800;color:#5c6b61;text-transform:uppercase;letter-spacing:.06em}
    .metric-card__value{font-size:34px;font-weight:900;margin:10px 0 0;color:#1a221c;line-height:1}
    .metric-card__sub{font-size:13px;color:#5c6b61;margin-top:8px;line-height:1.5}
    .dashboard-grid{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(300px,.85fr);gap:22px;align-items:start}
    .dashboard-grid > *,.panel-stack{min-width:0}
    .panel-stack{display:grid;gap:22px}
    .section-title{display:flex;align-items:end;justify-content:space-between;gap:14px;margin-bottom:14px;flex-wrap:wrap}
    .section-title h2{margin-bottom:0;font-size:18px}
    .section-title p{margin:0;color:var(--muted);font-size:13px}
    .data-chip{display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:700;background:#edf4ed;color:#27402b}
    .data-chip.ok{background:#edf7ef;color:#2f6b32}
    .data-chip.warning{background:#fff7e8;color:#9b7a2f}
    .data-chip.late{background:#fff0f1;color:#c4474c}
    .data-chip.neutral{background:#eef2f3;color:#5c6b61}
    .list-panel{display:grid;gap:12px}
    .focus-list{display:grid;gap:12px}
    .focus-item{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center;padding:14px 16px;border:1px solid #dde5dc;border-radius:16px;background:linear-gradient(180deg,#fff 0%,#f9fbf8 100%)}
    .focus-item strong{display:block;color:#1a221c;margin-bottom:4px}
    .focus-item small{display:block;color:var(--muted);line-height:1.45}
    .focus-item__meta{display:flex;flex-direction:column;align-items:flex-end;gap:8px;text-align:right}
    .focus-item__link{display:inline-flex;align-items:center;gap:8px;color:#2f6b32;text-decoration:none;font-weight:800}
    .focus-item__link:hover{text-decoration:underline}
    .summary-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .summary-card{padding:16px;border-radius:18px;border:1px solid #dde5dc;background:linear-gradient(180deg,#fff 0%,#f8faf7 100%)}
    .summary-card__label{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#5c6b61}
    .summary-card__value{margin-top:8px;font-size:28px;font-weight:900;color:#1a221c;line-height:1}
    .summary-card__sub{margin-top:6px;color:var(--muted);font-size:13px;line-height:1.5}
    .table-actions a{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:12px;background:#eef5ee;color:#27402b;text-decoration:none;font-weight:800}
    .table-actions a:hover{background:#e3efe5}
    .mini-list{display:grid;gap:10px}
    .mini-row{display:flex;justify-content:space-between;gap:12px;padding:12px 14px;border:1px solid #dde5dc;border-radius:14px;background:#fff}
    .mini-row strong{display:block}
    .mini-row span{display:block;color:var(--muted);font-size:13px;margin-top:2px}
    .table-responsive{border-radius:18px}
    .table thead th{position:sticky;top:0;z-index:1}
    @media (max-width: 1100px){
        .dashboard-hero__grid,.dashboard-grid{grid-template-columns:1fr}
        .dashboard-cards{grid-template-columns:repeat(2,minmax(0,1fr))}
    }
    @media (max-width: 760px){
        .dashboard-shell{gap:16px}
        .dashboard-hero{padding:20px 18px;border-radius:18px}
        .dashboard-hero h1{font-size:26px}
        .dashboard-hero p{font-size:14px}
        .dashboard-hero__meta,.summary-grid{grid-template-columns:1fr}
        .dashboard-actions a{flex:1 1 auto}
        .dashboard-grid,.panel-stack{gap:16px}
        .section-title{align-items:flex-start;flex-direction:column;gap:6px}
        .focus-item{grid-template-columns:1fr}
        .focus-item__meta{align-items:flex-start;text-align:left}
    }
    @media (max-width: 560px){
        .dashboard-cards{grid-template-columns:1fr}
        .metric-card{padding:16px}
        .mini-row{flex-direction:column;align-items:flex-start;gap:6px}
    }
</style>
