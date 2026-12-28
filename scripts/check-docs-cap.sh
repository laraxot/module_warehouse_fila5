#!/bin/sh
# Guard docs Fabrino (prototipo manuals 28/12/2026): cap 100 .md ricorsivi
# e 10 sottocartelle ricorsive sotto docs/ + file minimi manuals.
# Uso: scripts/check-docs-cap.sh [repo-root] [--commercialista]
set -eu
ROOT="${1:-.}"; COMM=0; [ "${2:-}" = "--commercialista" ] && COMM=1
DOCS="$ROOT/docs"; fail=0
md=$(find "$DOCS" -name '*.md' -type f | wc -l | tr -d ' ')
dirs=$(find "$DOCS" -mindepth 1 -type d | wc -l | tr -d ' ')
echo "docs: $md/100 .md, $dirs/10 sottocartelle"
[ "$md" -le 100 ] || { echo "FAIL cap .md"; fail=1; }
[ "$dirs" -le 10 ] || { echo "FAIL cap sottocartelle"; fail=1; }
for f in README guest user admin superadmin; do
  [ -f "$DOCS/manuals/$f.md" ] || { echo "FAIL manca docs/manuals/$f.md"; fail=1; }
done
[ -f "$DOCS/manuals/assets/README.md" ] || { echo "FAIL manca docs/manuals/assets/README.md"; fail=1; }
if [ "$COMM" = 1 ]; then
  [ -f "$DOCS/manuals/commercialista.md" ] || { echo "FAIL manca commercialista.md (ruolo reale)"; fail=1; }
elif [ -f "$DOCS/manuals/commercialista.md" ]; then
  echo "FAIL commercialista.md presente ma ruolo non reale in questo repo"; fail=1
fi
[ "$fail" = 0 ] && echo "OK guard docs"
exit "$fail"
