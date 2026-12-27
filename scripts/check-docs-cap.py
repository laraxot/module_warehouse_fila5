#!/usr/bin/env python3
"""Guard docs cap Laraxot: docs/ max 100 file .md ricorsivi e max 10
sottocartelle ricorsive. Uso: python3 scripts/check-docs-cap.py [docs_dir]
Exit 1 se il cap e' violato, con conteggi e cartelle eccedenti."""
import pathlib, sys
docs = pathlib.Path(sys.argv[1] if len(sys.argv) > 1 else "docs")
md = sorted(docs.rglob("*.md")) if docs.is_dir() else []
sub = sorted(p for p in docs.rglob("*") if p.is_dir()) if docs.is_dir() else []
print(f"{docs}: {len(md)} .md ricorsivi (cap 100), {len(sub)} sottocartelle ricorsive (cap 10)")
ok = len(md) <= 100 and len(sub) <= 10
if not ok:
    for p in sub: print("  subdir:", p)
    print("VIOLAZIONE cap docs: consolidare in docs/wiki/ + docs/manuals/, un file per argomento, aggiornare i link.")
sys.exit(0 if ok else 1)
