# 🥋 Avante Jiu-Jitsu Manager

Sistema de gerenciamento multi-filial para academias de Jiu-Jitsu.

## 🧱 Arquitetura

- **Laravel 13** - Framework PHP
- **PHP 8.4** - Runtime
- **MySQL 8.0** - Banco de dados
- **Breeze** - Autenticação
- **Blade** - Template engine
- **Docker** - Containerização

## 🔐 Regras de Negócio

### Usuários
- Dois tipos de roles: `super_admin` e `professor`
- **Super Admin**: Acesso total ao sistema, não vinculado a nenhuma filial
- **Professor**: Vinculado a uma filial específica, acessa apenas dados da sua filial

### Filiais
- Sistema multi-filial
- Cada filial tem muitos professores
- Cada filial tem muitos alunos
- Campos: `nome`, `status` (ativo/inativo)

### Alunos
- Vinculado a uma filial específica
- Professores veem apenas alunos da sua filial
- Super admin vê todos os alunos
- Campos: `nome`, `telefone`, `data_inicio`, `faixa`, `grau`, `status`, `filial_id`

### Permissões
- Apenas Super Admin pode gerenciar filiais
- Apenas Super Admin pode criar novos professores
- Professores veem e gerenciam alunos da sua filial apenas
- Sistema com filtro automático por filial (Global Scope)

## 📁 Estrutura de Pastas

```
avante-manager/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Filial.php
│   │   └── Aluno.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── FilialController.php
│   │   │   ├── ProfessorController.php
│   │   │   └── AlunoController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Scopes/
│       └── FilterByFilialScope.php
├── database/
│   ├── migrations/
│   │   ├── ...
│   │   ├── create_filials_table.php
│   │   ├── create_users_table.php
│   │   └── create_alunos_table.php
│   └── seeders/
└── resources/
    └── views/
        ├── filial/
        ├── professor/
        └── aluno/
```

## 🚀 Como Rodar

```bash
# Iniciar containers
docker-compose up -d

# Acessar a aplicação
http://localhost:8001

# Executar migrations
docker-compose run --rm app php artisan migrate

# Criar usuário super admin
docker-compose run --rm app php artisan tinker
```

## 🔄 Workflow de Desenvolvimento

1. Crie/edite migration com comentário explicando o que faz
2. Execute migration: `docker-compose run --rm app php artisan migrate`
3. Copilot completa os models
4. Crie/edite controllers com comentário
5. Copilot completa a lógica
6. Configure rotas em `routes/web.php`
7. Teste no navegador

## 📦 Próximas Fases

- ✅ Autenticação e autorização
- ⏳ Sistema de presença (check-in)
- ⏳ Controle de mensalidade
- ⏳ Dashboard com relatórios
- ⏳ Integração com WhatsApp
