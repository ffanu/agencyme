#!/usr/bin/env bash
set -euo pipefail

VERSION="${1:-1.0.0}"
ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DIST_DIR="${ROOT_DIR}/dist"
WORK_DIR="${DIST_DIR}/tmp/agencycrm-envato-${VERSION}"
OUT_ZIP="${DIST_DIR}/AgencyCRM-v${VERSION}-envato.zip"

rm -rf "${WORK_DIR}"
mkdir -p "${WORK_DIR}/AgencyCRM/Documentation"
mkdir -p "${WORK_DIR}/AgencyCRM/Installable"

if [[ ! -d "${ROOT_DIR}/Documentation" ]]; then
  echo "Missing Documentation/ folder. Create Documentation/index.html first."
  exit 1
fi

echo "Copying documentation..."
cp -R "${ROOT_DIR}/Documentation/." "${WORK_DIR}/AgencyCRM/Documentation/"

echo "Copying installable app (excluding local artifacts)..."
rsync -a \
  --exclude ".env" \
  --exclude ".git" \
  --exclude "node_modules" \
  --exclude "storage/logs" \
  --exclude "storage/framework" \
  --exclude "storage/app/private" \
  --exclude "database/database.sqlite" \
  --exclude "Documentation" \
  --exclude "dist" \
  --exclude "scripts" \
  "${ROOT_DIR}/" "${WORK_DIR}/AgencyCRM/Installable/"

# Re-create required writable directories (excluded above to avoid packaging local runtime artifacts).
for d in \
  "storage/logs" \
  "storage/framework/cache" \
  "storage/framework/sessions" \
  "storage/framework/views" \
  "storage/app/private"
do
  mkdir -p "${WORK_DIR}/AgencyCRM/Installable/${d}"
  printf "*\n!.gitignore\n" > "${WORK_DIR}/AgencyCRM/Installable/${d}/.gitignore"
done

# Provide a blank SQLite file for local development convenience (optional).
mkdir -p "${WORK_DIR}/AgencyCRM/Installable/database"
touch "${WORK_DIR}/AgencyCRM/Installable/database/database.sqlite"

cat > "${WORK_DIR}/AgencyCRM/Installable/README.txt" <<'EOF'
AgencyCRM (Laravel) - Installable Package

Quick install:
1) Copy .env.example to .env
2) Set database credentials (MySQL recommended). Optional MySQL import: database/mysql/schema.sql
3) Run: php artisan key:generate
4) Run: php artisan migrate --seed --force

Web root:
- Point your web server document root to the public/ directory.

Default routes:
- /login
- /admin (admin/staff)
- /portal (client)

EOF

echo "Creating zip: ${OUT_ZIP}"
rm -f "${OUT_ZIP}"
(cd "${WORK_DIR}" && zip -r "${OUT_ZIP}" "AgencyCRM" >/dev/null)

echo "Done."
echo "Output: ${OUT_ZIP}"
