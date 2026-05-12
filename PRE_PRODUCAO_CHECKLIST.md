# ✅ PRÉ-PRODUÇÃO CHECKLIST - Avante

**Data:** __________________  
**Responsável:** __________________  
**Versão:** __________________

---

## 🔐 SEGURANÇA (CRÍTICO)

- [ ] `APP_DEBUG=false` em `.env.production`
- [ ] `APP_ENV=production` em `.env.production`
- [ ] `APP_KEY` gerado e único (não use o padrão)
- [ ] Senha admin forte (mínimo 16 caracteres, incluir símbolos)
- [ ] Senha database alterada da padrão (não usar `avante_password`)
- [ ] Senha MySQL root alterada da padrão
- [ ] Arquivo `.env` não está no versionamento (verificar `.gitignore`)
- [ ] Arquivo `.env.production` não está público
- [ ] SSL/TLS instalado e configurado
- [ ] CORS headers configurados corretamente
- [ ] X-Frame-Options: SAMEORIGIN ativado
- [ ] X-Content-Type-Options: nosniff ativado
- [ ] Helmet headers instalados (recomendado)

---

## 🗄️ DATABASE

- [ ] Migrations executadas com sucesso
- [ ] Seeder executado (super admin criado)
- [ ] Índices no banco de dados criados
- [ ] Limites de conexão configurados (max_connections >= 100)
- [ ] UTF-8 configurado como charset padrão
- [ ] Backup automático configurado
- [ ] Plano de recuperação de desastres definido
- [ ] Foreign key constraints habilitadas

---

## 🚀 PERFORMANCE & CACHING

- [ ] OPcache habilitado com config otimizada
- [ ] View caching ativo (`php artisan view:cache`)
- [ ] Config caching ativo (`php artisan config:cache`)
- [ ] Route caching ativo (`php artisan route:cache`)
- [ ] Nginx gzip ativado
- [ ] Static content caching configurado (1 ano para .css/.js)
- [ ] Compression headers implementados
- [ ] Database query logging desativado em produção
- [ ] Logs de debug setados para "warning" ou "error"

---

## 🔄 CONTAINERS & ORCHESTRAÇÃO

- [ ] Docker Images otimizadas (usar Alpine quando possível)
- [ ] Volumes persistentes configurados corretamente
- [ ] Restart policies setadas para "unless-stopped"
- [ ] Health checks implementados e funcionando
- [ ] Limites de memória definidos por container
- [ ] Logging centralizado configurado
- [ ] Network isolation (bridge network privada)
- [ ] Non-root user para executar PHP-FPM

---

## ✉️ EMAIL & NOTIFICAÇÕES

- [ ] SMTP configurado com provedor real (não usar fake)
- [ ] Sender email verificado
- [ ] Templates de email testados
- [ ] Bounce handling configurado
- [ ] Log de emails em banco de dados (optional)

---

## 📊 MONITORAMENTO & LOGS

- [ ] Estrutura de logs definida (Laravel logs)
- [ ] Rotação de logs configurada
- [ ] Erros são registrados com stack trace completo
- [ ] Acesso HTTP registrado (nginx logs)
- [ ] Query logging desativado em produção
- [ ] Alertas configurados para:
  - [ ] Espaço em disco < 10%
  - [ ] Errors em logs à cada hora
  - [ ] CPU > 80% por 5 min
  - [ ] Memory > 85%

---

## 🛡️ AUTENTICAÇÃO & AUTORIZAÇÃO

- [ ] Login por email funciona
- [ ] Login por CPF funciona
- [ ] Senha reset implementado (recomendado)
- [ ] Session timeout configurado
- [ ] CSRF protection ativo
- [ ] Rate limiting para login: 10 tentativas/minuto
- [ ] Rate limiting para API/públicas: 60 req/minuto
- [ ] Roles definidas corretamente (admin, professor, aluno)
- [ ] Permissions por role implementadas e testadas
- [ ] Logout invalida session adequadamente

---

## 🌐 NETWORKING & CDN

- [ ] SSL/TLS versão 1.2+ apenas (TLS 1.0 e 1.1 desativadas)
- [ ] Certificado válido (não self-signed)
- [ ] Certificado com validade > 30 dias
- [ ] HTTP redirect para HTTPS funcionando
- [ ] Firewall regras configuradas
- [ ] Rate limiting por IP implementado
- [ ] DDoS protection configurado (recomendado)
- [ ] CDN para static files configurado (optional)

---

## 📱 API & INTEGRAÇÕES

- [ ] CORS headers configurados (apenas domínios autorizados)
- [ ] JSONP desativado
- [ ] API versioning implementado (recomendado)
- [ ] Documentação API atualizada
- [ ] Mock endpoints testados
- [ ] Rate limiting por usuário implementado
- [ ] API keys gerenciadas com segurança

---

## 🧪 TESTES PRÉ-PRODUÇÃO

### Funcionalidade
- [ ] Login com email funciona
- [ ] Login com CPF funciona
- [ ] Logout funciona
- [ ] Criar filial funciona
- [ ] Criar professor funciona
- [ ] Gerar convite funciona
- [ ] Acessar convite público funciona
- [ ] Registrar via convite funciona
- [ ] Criar graduação funciona
- [ ] Criar mensalidade funciona
- [ ] Dashboard carrega corretamente
- [ ] Relatórios executam sem erro

### Segurança
- [ ] SQL Injection não funciona
- [ ] XSS não é possível
- [ ] CSRF token validado
- [ ] Autenticação requerida nas rotas protegidas
- [ ] Autorização verificada por role
- [ ] CPF não pode ser alterado após criação
- [ ] Links de convite expiram corretamente
- [ ] Usuário não pode acessar dados de outro

### Performance
- [ ] Dashboard carrega em < 2 segundos
- [ ] Lista de alunos carrega em < 1 segundo (com 1000 alunos)
- [ ] Relatório executa em < 5 segundos
- [ ] Sem query N+1 (verified com debug bar)
- [ ] CPU < 50% em carga normal
- [ ] Memória < 60% em carga normal

### Mobile/Responsividade
- [ ] Layout responsivo em mobile
- [ ] Inputs têm min-height 48px
- [ ] Toque funciona em todos os botões
- [ ] Sem horizontal scroll em 320px

---

## 📋 COMPLIANCE & LEGAL

- [ ] LGPD compliance (dados pessoais protegidos)
- [ ] Termos de Serviço atualizados
- [ ] Política de Privacidade publicada
- [ ] Consentimento para cookies/tracking
- [ ] Dados sensíveis (CPF) criptografados em repouso (recomendado)
- [ ] Auditoria de acesso implementada

---

## 🔖 CONFIGURAÇÃO FINAL

- [ ] `.env.production` preenchido completamente
- [ ] `docker-compose.production.yml` configurado
- [ ] `Dockerfile.production` buildável
- [ ] `nginx.conf` com SSL configurado
- [ ] Certificado SSL copiado para `/ssl/`
- [ ] Deploy script testado localmente
- [ ] Rollback plan documentado
- [ ] Contatos de emergência documentados

---

## 🚀 GO-LIVE CHECKLIST

- [ ] Backup completo antes de deploy realizado
- [ ] Deploy script executado com sucesso
- [ ] Health checks passando 100%
- [ ] Nenhum erro nos logs
- [ ] Super admin consegue fazer login
- [ ] Básicas operações funcionam
- [ ] Monitoramento ativado
- [ ] On-call rotation estabelecida
- [ ] Rollback preparado
- [ ] Comunicação ao usuários realizada

---

## 📞 CONTATOS DE EMERGÊNCIA

| Cargo | Nome | Telefone | Email |
|-------|------|----------|-------|
| DevOps Lead | | | |
| Project Manager | | | |
| Sistema Admin | | | |
| Suporte Técnico | | | |

---

## 📝 NOTAS & OBSERVAÇÕES

```
_________________________________________________________________

_________________________________________________________________

_________________________________________________________________

_________________________________________________________________
```

---

**Assinado por:** __________________ em __________________

**Revisado por:** __________________ em __________________

**Aprovado para produção em:** __________________
