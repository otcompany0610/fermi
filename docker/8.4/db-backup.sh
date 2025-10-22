#!/usr/bin/env bash
set -euo pipefail

# db-backup.sh
# Create a PostgreSQL custom-format dump using DB settings from Laravel .env.
# Usage:
#   db-backup [output_path]
# Defaults:
#   output_path = /var/www/html/database.dump

ENV_FILE=${ENV_FILE:-/var/www/html/.env}
OUT_FILE=${1:-/var/www/html/database.dump}

if [[ ! -f "$ENV_FILE" ]]; then
  echo "[db-backup] .env file not found at: $ENV_FILE" >&2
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
  echo "[db-backup] Warning: DB_PASSWORD is empty; continuing without password." >&2
fi

mkdir -p "$(dirname "$OUT_FILE")"

export PGPASSWORD="$DB_PASSWORD"
echo "[db-backup] Dumping database '$DB_DATABASE' from $DB_HOST:$DB_PORT as user '$DB_USERNAME' to $OUT_FILE ..."
pg_dump \
  -h "$DB_HOST" \
  -p "$DB_PORT" \
  -U "$DB_USERNAME" \
  -d "$DB_DATABASE" \
  -Fc \
  -f "$OUT_FILE"
unset PGPASSWORD

echo "[db-backup] Done."
