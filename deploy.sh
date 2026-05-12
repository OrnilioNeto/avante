#!/bin/bash

###########################################################################
# Avante Production Deploy Script
# Uso: ./deploy.sh [environment]
# Exemplo: ./deploy.sh production
###########################################################################

set -e  # Exit on any error

ENVIRONMENT=${1:-production}
COMPOSE_FILE="docker-compose.${ENVIRONMENT}.yml"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="./backups"

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Functions
log_info() {
    echo -e "${GREEN}ℹ️  $1${NC}"
}

log_warn() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

log_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Check prerequisites
check_prerequisites() {
    log_info "Verificando pré-requisitos..."
    
    if ! command -v docker &> /dev/null; then
        log_error "Docker não está instalado"
        exit 1
    fi
    
    if ! command -v docker-compose &> /dev/null; then
        log_error "Docker Compose não está instalado"
        exit 1
    fi
    
    if [ ! -f "$COMPOSE_FILE" ]; then
        log_error "Arquivo $COMPOSE_FILE não encontrado"
        exit 1
    fi
    
    if [ ! -f "avante-manager/.env.${ENVIRONMENT}" ]; then
        log_warn "Arquivo .env.${ENVIRONMENT} não encontrado em avante-manager/"
        log_warn "Certifique-se de ter criado este arquivo com as variáveis de produção"
        read -p "Continuar? (s/n) " -n 1 -r
        echo
        if [[ ! $REPLY =~ ^[Ss]$ ]]; then
            exit 1
        fi
    fi
    
    log_info "✅ Todos os pré-requisitos atendidos"
}

# Create backup
create_backup() {
    log_info "Criando backup do banco de dados..."
    
    mkdir -p "$BACKUP_DIR"
    
    BACKUP_FILE="${BACKUP_DIR}/avante_db_backup_${TIMESTAMP}.sql"
    
    docker-compose -f "$COMPOSE_FILE" exec -T mysql \
        mysqldump -u "${DB_USERNAME}" -p"${DB_PASSWORD}" "${DB_DATABASE}" \
        > "$BACKUP_FILE" 2>/dev/null || {
        log_error "Falha ao criar backup"
        return 1
    }
    
    # Compress backup
    gzip "$BACKUP_FILE"
    BACKUP_FILE="${BACKUP_FILE}.gz"
    
    log_info "✅ Backup criado: $BACKUP_FILE"
    echo "$BACKUP_FILE"
}

# Build images
build_images() {
    log_info "Construindo imagens Docker..."
    
    docker-compose -f "$COMPOSE_FILE" build
    
    log_info "✅ Imagens construídas com sucesso"
}

# Start containers
start_containers() {
    log_info "Iniciando containers..."
    
    docker-compose -f "$COMPOSE_FILE" up -d
    
    log_info "Aguardando containers estarem prontos..."
    sleep 15
    
    log_info "✅ Containers iniciados"
}

# Run migrations
run_migrations() {
    log_info "Executando migrations..."
    
    docker-compose -f "$COMPOSE_FILE" exec -T app \
        php artisan migrate --force || {
        log_error "Falha ao executar migrations"
        return 1
    }
    
    log_info "✅ Migrations executadas com sucesso"
}

# Run seeders
run_seeders() {
    log_info "Executando seeders..."
    
    docker-compose -f "$COMPOSE_FILE" exec -T app \
        php artisan db:seed --class=DatabaseSeeder || {
        log_error "Falha ao executar seeders"
        return 1
    }
    
    log_info "✅ Seeders executados com sucesso"
}

# Optimize Laravel
optimize_laravel() {
    log_info "Otimizando Laravel..."
    
    docker-compose -f "$COMPOSE_FILE" exec -T app php artisan optimize
    docker-compose -f "$COMPOSE_FILE" exec -T app php artisan route:cache
    docker-compose -f "$COMPOSE_FILE" exec -T app php artisan config:cache
    docker-compose -f "$COMPOSE_FILE" exec -T app php artisan view:cache
    
    log_info "✅ Laravel otimizado"
}

# Health checks
run_health_checks() {
    log_info "Executando health checks..."
    
    # Check containers status
    log_info "Verificando status dos containers..."
    docker-compose -f "$COMPOSE_FILE" ps
    
    # Check app healthcheck
    log_info "Verificando app healthcheck..."
    HEALTH=$(docker-compose -f "$COMPOSE_FILE" exec -T app curl -s http://localhost:9000/health || echo "FAIL")
    if [ "$HEALTH" != "FAIL" ]; then
        log_info "✅ App healthcheck OK"
    else
        log_warn "⚠️  App healthcheck falhou"
    fi
    
    # Check MySQL
    log_info "Verificando MySQL..."
    docker-compose -f "$COMPOSE_FILE" exec -T mysql mysql -u root -p${MYSQL_ROOT_PASSWORD} -e "SELECT 1;" > /dev/null 2>&1 && \
        log_info "✅ MySQL OK" || \
        log_error "MySQL não respondendo"
    
    # Check nginx
    log_info "Verificando nginx..."
    docker-compose -f "$COMPOSE_FILE" exec -T nginx wget -q -O- http://localhost:80/ > /dev/null 2>&1 && \
        log_info "✅ nginx OK" || \
        log_warn "⚠️  nginx não respondendo"
}

# Display post-deployment info
post_deployment_info() {
    log_info "=========================================="
    log_info "Deploy Completado com Sucesso! 🎉"
    log_info "=========================================="
    
    echo ""
    echo "📋 Informações de Acesso:"
    echo "  Usuário Admin: admin@avante.test"
    echo "  Senha: Conforme ADMIN_PASSWORD em .env.${ENVIRONMENT}"
    echo ""
    echo "🌐 URLs:"
    echo "  Dashboard: https://seu-dominio.com.br/dashboard"
    echo "  Login: https://seu-dominio.com.br/login"
    echo ""
    echo "📊 Logs:"
    echo "  docker-compose -f $COMPOSE_FILE logs -f app"
    echo "  docker-compose -f $COMPOSE_FILE logs -f nginx"
    echo "  docker-compose -f $COMPOSE_FILE logs -f mysql"
    echo ""
    echo "💾 Backup:"
    echo "  Local: $BACKUP_FILE"
    echo ""
    echo "=========================================="
}

# Main flow
main() {
    log_info "🚀 Iniciando deploy para ambiente: $ENVIRONMENT"
    
    check_prerequisites
    
    read -p "Criar backup antes de deploy? (recomendado) (s/n) " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Ss]$ ]]; then
        create_backup
    fi
    
    build_images
    start_containers
    
    if [ "$ENVIRONMENT" = "production" ]; then
        run_migrations
        read -p "Executar seeders? (vai criar super admin) (s/n) " -n 1 -r
        echo
        if [[ $REPLY =~ ^[Ss]$ ]]; then
            run_seeders
        fi
    fi
    
    optimize_laravel
    run_health_checks
    post_deployment_info
}

# Run main
main
