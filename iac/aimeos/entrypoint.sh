#!/bin/sh
set -eu

APP_DIR="/var/www/html"
ROLE="${CONTAINER_ROLE:-app}"
MARKER_FILE="${APP_DIR}/storage/app/.aimeos_initialized"

cd "${APP_DIR}"

# Garante estrutura mínima nos volumes persistentes montados
mkdir -p \
  "${APP_DIR}/storage/app/public" \
  "${APP_DIR}/storage/framework/cache/data" \
  "${APP_DIR}/storage/framework/sessions" \
  "${APP_DIR}/storage/framework/views" \
  "${APP_DIR}/storage/logs" \
  "${APP_DIR}/storage/secure" \
  "${APP_DIR}/bootstrap/cache" \
  "${APP_DIR}/public/aimeos"

chown -R www-data:www-data \
  "${APP_DIR}/storage" \
  "${APP_DIR}/bootstrap/cache" \
  "${APP_DIR}/public/aimeos"

# Aguarda disponibilidade do banco MariaDB antes de iniciar a aplicação
DB_ADMIN_CMD="$(command -v mariadb-admin || command -v mysqladmin)"
echo "[entrypoint] Aguardando MariaDB em ${DB_HOST:-db}:${DB_PORT:-3306}..."
retries=60
until "${DB_ADMIN_CMD}" ping -h "${DB_HOST:-db}" -P "${DB_PORT:-3306}" -u "${DB_USERNAME:-aimeos}" -p"${DB_PASSWORD}" --silent >/dev/null 2>&1; do
  retries=$((retries - 1))
  if [ "${retries}" -le 0 ]; then
    echo "[entrypoint] ERRO: Tempo esgotado aguardando MariaDB." >&2
    exit 1
  fi
  sleep 2
done
echo "[entrypoint] MariaDB disponível."

if [ "${ROLE}" = "app" ]; then
  if [ ! -f "${MARKER_FILE}" ]; then
    echo "[entrypoint] Primeira inicialização detectada. Executando migrações Laravel..."
    su -s /bin/sh www-data -c "php artisan migrate --force --no-interaction"

    if [ "${AIMEOS_DEMO:-1}" = "1" ]; then
      echo "[entrypoint] Inicializando esquema Aimeos e aplicando catalogo TerraDrop..."
      su -s /bin/sh www-data -c "php artisan aimeos:setup --option=setup/default/demo:1"
      su -s /bin/sh www-data -c "php /var/www/html/setup-terradrop.php"
    else
      echo "[entrypoint] Inicializando esquema Aimeos limpo (produção)..."
      su -s /bin/sh www-data -c "php artisan aimeos:setup"
    fi

    su -s /bin/sh www-data -c "php artisan storage:link" || true
    su -s /bin/sh www-data -c "php artisan aimeos:clear" || true
    su -s /bin/sh www-data -c "touch '${MARKER_FILE}'"
    echo "[entrypoint] Inicialização do Aimeos concluída com sucesso."
  else
    echo "[entrypoint] Ambiente já inicializado. Atualizando cache..."
    su -s /bin/sh www-data -c "php artisan config:clear" || true
    su -s /bin/sh www-data -c "php artisan aimeos:clear" || true
  fi

  exec "$@"
fi

if [ "${ROLE}" = "scheduler" ]; then
  echo "[entrypoint] Aguardando inicialização concluída pelo serviço app..."
  while [ ! -f "${MARKER_FILE}" ]; do
    sleep 3
  done

  echo "[entrypoint] Iniciando agendador de tarefas Aimeos (aimeos:jobs)..."
  while true; do
    su -s /bin/sh www-data -c 'php artisan aimeos:jobs "order/email/delivery order/email/payment order/email/voucher order/service/delivery product/bought subscription/process/begin subscription/process/end"' || true
    su -s /bin/sh www-data -c 'php artisan schedule:run --no-interaction' || true
    sleep 60
  done
fi

exec "$@"
