#!/usr/bin/env bash
set -euo pipefail

# db-restore.sh
# Restore a PostgreSQL custom-format dump using DB settings from Laravel .env.
# Usage:
#   db-restore [input_path]
# Defaults:
#   input_path = /var/www/html/database.dump

ENV_FILE=${ENV_FILE:-/var/www/html/.env}
IN_FILE=${1:-/var/www/html/database.dump}

if [[ ! -f "$ENV_FILE" ]]; then
  echo "[db-restore] .env file not found at: $ENV_FILE" >&2
  exit 1
fi

if [[ ! -f "$IN_FILE" ]]; then
  echo "[db-restore] Dump file not found: $IN_FILE" >&2
  exit 1
fi

# Load environment variables from .env
set -a
# shellcheck disable=SC1090
source "$ENV_FILE"
set +a

DB_HOST=${DB_HOST:-pgsql}
DB_PORT=${DB_PORT:-5432}
DB_DATABASE=${DB_DATABASE:-postgres}
DB_USERNAME=${DB_USERNAME:-postgres}
DB_PASSWORD=${DB_PASSWORD:-}

if [[ -z "$DB_PASSWORD" ]]; then
  echo "[db-restore] Warning: DB_PASSWORD is empty; continuing without password." >&2
fi

export PGPASSWORD="$DB_PASSWORD"
echo "[db-restore] Dropping database '$DB_DATABASE' (if exists) on $DB_HOST:$DB_PORT ..."
# Try to drop DB; ignore error if it doesn't exist or lacking permission
if ! dropdb -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" --if-exists "$DB_DATABASE"; then
  echo "[db-restore] dropdb failed or not permitted; attempting schema reset instead ..."
  psql -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" -d "$DB_DATABASE" -v ON_ERROR_STOP=1 -c "DROP SCHEMA IF EXISTS public CASCADE; CREATE SCHEMA public;"
fi

echo "[db-restore] Creating database '$DB_DATABASE' (if needed) ..."
createdb -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" "$DB_DATABASE" || true

echo "[db-restore] Restoring from $IN_FILE into database '$DB_DATABASE' ..."
pg_restore \
  -h "$DB_HOST" \
  -p "$DB_PORT" \
  -U "$DB_USERNAME" \
  -d "$DB_DATABASE" \
  -v \
  "$IN_FILE"
unset PGPASSWORD

echo "[db-restore] Done."
