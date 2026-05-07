<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Avante - Sistema de Gestão</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Arial,sans-serif;background:radial-gradient(circle at top left,rgba(47,107,50,.06),transparent 30%),linear-gradient(135deg,#0f1511 0%,#223026 45%,#7e1d3d 100%);min-height:100vh;display:flex;justify-content:center;align-items:center;padding:20px}
.container{background:linear-gradient(180deg,#fff 0%,#f8faf7 100%);border-radius:24px;box-shadow:0 20px 60px rgba(15,21,17,.20);max-width:520px;width:100%;padding:40px;text-align:center;border:1px solid #dde5dc}
.logo-section{margin-bottom:30px}
.logo{width:88px;height:88px;margin:0 auto 18px;object-fit:contain;filter:drop-shadow(0 8px 16px rgba(15,21,17,.12))}
h1{color:#0f1511;font-size:28px;margin-bottom:8px;font-weight:800}
.subtitle{color:#5c6b61;font-size:15px;margin-bottom:24px;font-weight:500}
.status-bar{background:linear-gradient(135deg,#2f6b32 0%,#7e1d3d 100%);color:white;padding:14px;border-radius:16px;margin-bottom:24px;font-weight:600;box-shadow:0 12px 26px rgba(47,107,50,.18)}
.btn-login{display:inline-block;background:linear-gradient(135deg,#2f6b32 0%,#7e1d3d 100%);color:white;padding:14px 32px;text-decoration:none;border-radius:14px;font-weight:800;transition:all 0.2s;border:none;cursor:pointer;box-shadow:0 12px 26px rgba(47,107,50,.18)}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(126,29,61,.24)}
.credentials{background:linear-gradient(180deg,#eef5ee 0%,#f4f7f3 100%);border-left:4px solid #2f6b32;padding:20px;margin-top:24px;border-radius:16px;text-align:left;border:1px solid #d9e6d8}
.credentials h3{color:#1a221c;margin-bottom:12px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.04em}
.cred-item{color:#243126;margin:8px 0;font-size:13px;font-family:'Courier New',monospace}
.cred-label{font-weight:700;color:#2f6b32}
.divider{height:1px;background:#d9e6d8;margin:16px 0}
</style>
</head>
<body>
<div class="container">
<div class="logo-section">
<img src="/images/avante.jpeg" alt="Avante Jiu-Jitsu" class="logo">
</div>
<h1>Avante Jiu-Jitsu</h1>
<div class="subtitle">Sistema de Gestão Multi-Filial</div>
<div class="status-bar">✓ Sistema Online - Pronto para Teste</div>
<a href="{{ route('login') }}" class="btn-login">🔓 Entrar no Sistema</a>
<div class="credentials">
<h3>Credenciais de Teste:</h3>
<div class="cred-item"><span class="cred-label">Admin:</span> admin@avante.test</div>
<div class="cred-item"><span class="cred-label">Senha:</span> password</div>
<div class="divider"></div>
<div class="cred-item"><span class="cred-label">Professor:</span> prof@avante.test</div>
<div class="cred-item"><span class="cred-label">Senha:</span> password</div>
</div>
</div>
</body>
</html>
