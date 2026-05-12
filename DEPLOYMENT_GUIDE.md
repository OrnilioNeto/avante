# 🚀 Guia Completo de Deploy em Produção - Avante

**Última atualização:** 12/05/2026  
**Servidor de Produção:** Valuehost  
**Versão Laravel:** 13.7  
**PHP:** 8.4-fpm  
**Database:** MySQL 8.0

---

## 📋 Pré-requisitos

- [ ] Acesso SSH ao servidor Valuehost
- [ ] Docker e Docker Compose instalados no servidor
- [ ] Domínio configurado com DNS apontando para o servidor
- [ ] Certificado SSL válido (pode usar Let's Encrypt)
- [ ] 2GB RAM mínimo (recomendado 4GB)
- [ ] 10GB espaço livre em disco

---

## 🔐 Configuração de Variáveis de Ambiente

### 1️⃣ Gerar APP_KEY
No seu servidor local:
```bash
cd avante-manager
php artisan key:generate --show
```
Copie o valor gerado (formato: `base64:...`)

### 2️⃣ Gerar Senha Admin Forte
```bash
openssl rand -base64 32
```

### 3️⃣ Gerar Senha Database Forte
```bash
openssl rand -base64 20
```

### 4️⃣ Configurar .env.production
Na raiz do repositório `avante-manager/.env.production`:

```env
APP_NAME=Avante
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seu-dominio.com.br
APP_KEY=base64:SUBSTITUA_PELO_SEU_APP_KEY_GERADO

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_LEVEL=warning

# DATABASE
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=avante_db
DB_USERNAME=avante_user
DB_PASSWORD=SUBSTITUA_POR_SENHA_SEGURA_GERADA

# CACHE & SESSION
CACHE_STORE=file
SESSION_DRIVER=file
SESSION_ENCRYPT=true
QUEUE_CONNECTION=sync
VIEW_COMPILED_PATH=/app/storage/framework/views

# ADMIN USER
ADMIN_PASSWORD=SUBSTITUA_POR_SENHA_ADMIN_SEGURA

# EMAIL (Configure com seu serviço de email)
MAIL_MAILER=smtp
MAIL_HOST=smtp.seu-provider.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@seu-dominio.com
MAIL_PASSWORD=sua-senha-email
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@seu-dominio.com
MAIL_FROM_NAME=Avante

# LOCALIZATION
APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_FAKER_LOCALE=pt_BR
```

---

## 🚀 Passo a Passo de Deploy

### Passo 1: Clone o repositório no servidor
```bash
cd /home/usuario/public_html  # ou seu diretório público
git clone YOUR_REPO_URL avante
cd avante
```

### Passo 2: Configure o arquivo .env.production
```bash
# Copie do seu local ou crie manualmente
cp avante-manager/.env.production.example avante-manager/.env.production

# Edite com seus valores
nano avante-manager/.env.production
```

### Passo 3: Construa as imagens Docker
```bash
# Use a versão de produção
docker-compose -f docker-compose.production.yml build
```

### Passo 4: Inicie os containers
```bash
docker-compose -f docker-compose.production.yml up -d
```

### Passo 5: Execute migrations e seeders
```bash
# Aguarde o MySQL estar pronto (timeout 30s)
sleep 30

# Run migrations
docker-compose -f docker-compose.production.yml exec -T app php artisan migrate --force

# Run seeders (cria super admin)
docker-compose -f docker-compose.production.yml exec -T app php artisan db:seed --class=DatabaseSeeder
```

### Passo 6: Clear caches e optimize
```bash
docker-compose -f docker-compose.production.yml exec -T app php artisan optimize
docker-compose -f docker-compose.production.yml exec -T app php artisan route:cache
docker-compose -f docker-compose.production.yml exec -T app php artisan config:cache
docker-compose -f docker-compose.production.yml exec -T app php artisan view:cache
```

### Passo 7: Configure SSL (Let's Encrypt)
```bash
# Instale certbot no servidor
sudo apt-get update
sudo apt-get install certbot python3-certbot-nginx

# Gere certificado (nginx deve estar rodando)
sudo certbot certonly --standalonealone \
  -d seu-dominio.com.br \
  -d www.seu-dominio.com.br \
  --agree-tos \
  -m seu-email@seu-dominio.com

# Copie certificados para a aplicação
mkdir -p ssl/
cp /etc/letsencrypt/live/seu-dominio.com.br/fullchain.pem ssl/
cp /etc/letsencrypt/live/seu-dominio.com.br/privkey.pem ssl/
chmod 644 ssl/*
```

### Passo 8: Atualizar nginx.conf para HTTPS
Edite o arquivo `nginx.conf`:
```nginx
# Redirecionar HTTP para HTTPS
server {
    listen 80;
    server_name seu-dominio.com.br www.seu-dominio.com.br;
    return 301 https://$server_name$request_uri;
}

# HTTPS
server {
    listen 443 ssl http2;
    server_name seu-dominio.com.br www.seu-dominio.com.br;
    
    ssl_certificate /etc/nginx/ssl/fullchain.pem;
    ssl_certificate_key /etc/nginx/ssl/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    
    # ... resto da configuração
}
```

### Passo 9: Restart containers com nova configuração
```bash
docker-compose -f docker-compose.production.yml restart nginx
```

### Passo 10: Teste a aplicação
```bash
# Verifique saúde dos containers
docker-compose -f docker-compose.production.yml ps

# Teste healthcheck
curl -I https://seu-dominio.com.br/

# Acesse em seu navegador
# https://seu-dominio.com.br
```

---

## 🔍 Verificações Finais

**Checklist de Segurança:**
- [ ] `APP_DEBUG=false` em produção
- [ ] `APP_ENV=production` em produção
- [ ] Senha admin forte (mínimo 16 caracteres)
- [ ] Certificado SSL válido instalado
- [ ] Rate limiting ativo em rotas públicas (login, convites)
- [ ] Logs configurados para warning/error apenas
- [ ] DATABASE com usuário non-root
- [ ] Backups diários do MySQL configurados

**Checklist de Performance:**
- [ ] OPcache habilitado (8.4)
- [ ] Nginx gzip ativo
- [ ] View caching ativo (`php artisan view:cache`)
- [ ] Config caching ativo (`php artisan config:cache`)
- [ ] Route caching ativo (`php artisan route:cache`)

**Checker de Funcionamento:**
```bash
# Login teste
# Email: admin@avante.test
# Senha: A QUE VOCÊ DEFINIU NO ADMIN_PASSWORD

# Criar professor teste
# Gerar convite e testar link público
# Criar aluno via convite público
```

---

## 📊 Monitoramento Contínuo

### Verificar logs em tempo real
```bash
docker-compose -f docker-compose.production.yml logs -f app
docker-compose -f docker-compose.production.yml logs -f nginx
docker-compose -f docker-compose.production.yml logs -f mysql
```

### Performance MySQL
```bash
docker-compose -f docker-compose.production.yml exec mysql mysql -u avante_user -p -e "SHOW PROCESSLIST;"
docker-compose -f docker-compose.production.yml exec mysql mysql -u avante_user -p -e "SHOW STATUS LIKE 'Connections';"
```

### Espaço de disco
```bash
docker system df
docker volume ls
```

---

## 🔄 Updates e Patches

### Atualizar aplicação
```bash
# Pull novos commits
git pull origin main

# Rebuild se houver mudanças no Dockerfile
docker-compose -f docker-compose.production.yml build

# Restart containers
docker-compose -f docker-compose.production.yml up -d

# Execute migrations se necessário
docker-compose -f docker-compose.production.yml exec app php artisan migrate --force

# Clear caches
docker-compose -f docker-compose.production.yml exec app php artisan optimize:clear
```

### Backup do database
```bash
# Backup completo
docker-compose -f docker-compose.production.yml exec mysql \
  mysqldump -u avante_user -p avante_db > backup_$(date +%Y%m%d_%H%M%S).sql

# Restaurar
docker-compose -f docker-compose.production.yml exec -T mysql \
  mysql -u avante_user -p avante_db < backup_YYYYMMDD_HHMMSS.sql
```

---

## ⚠️ Troubleshooting

### Container não inicia
```bash
docker-compose -f docker-compose.production.yml logs app | tail -50
docker inspect avante_app_prod  # ver detalhes do erro
```

### Erro 502 Bad Gateway
- Verifique se `app` container está rodando: `docker ps`
- Verifique logs: `docker logs avante_app_prod`
- Reinicie: `docker-compose -f docker-compose.production.yml restart app nginx`

### Database connection refused
- Verifique MySQL: `docker-compose -f docker-compose.production.yml exec mysql mysql -u root -p -e "SELECT 1;"`
- Verifique credenciais em `.env.production`

### Permissão negada em storage/
```bash
docker-compose exec app chown -R www-data:www-data /app/storage
docker-compose exec app chmod -R 775 /app/storage
```

---

## 📞 Suporte

Para dúvidas sobre deploy, consulte a documentação oficial:
- Laravel: https://laravel.com/docs/13/deployment
- Docker: https://docs.docker.com
- ValueHost: [seu painel de controle]

**Data de deploy:** _______________________  
**Responsável:** _______________________  
**Versão do código:** _______________________
