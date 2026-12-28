# Manuali Warehouse

Warehouse è il magazzino unico di Laraxot: risponde a tre domande —
cosa c'è, quanto ce n'è, dove si trova. Modelli reali: `Warehouse`,
`Area`, `Location`, `StockUnit`, `StockMovement`. Interfaccia Filament
dichiarata nel modulo: `WarehouseResource`, `AreaResource`,
`LocationResource`, `StockUnitResource`, `StockMovementResource`,
`WarehouseMapPage`, `AreaOccupancyWidget`.

## Stato: reale e pianificato

- **Reale (verificato)**: migrazione iTER7 di Inventory e degli
  articoli di Catalog in Warehouse (articoli, ledger append-only,
  scarico su commessa, kit materiali) e enum `StockMovementKindEnum`
  in prototipo Laraxot (`HasColor`/`HasIcon`/`HasLabel` + `EnumTrait`,
  traduzioni it/en) — commit remoti del 23 dicembre 2026, HEAD
  `2066264` letto il 25 dicembre 2026.
- **Dipendenza esterna dichiarata**: `module.json` richiede Xot e
  **Labeling**, ma Labeling non è tra i 19 moduli montati in
  base_fabrino_fila5 e non entra in silenzio: o entra con ADR, o la
  dipendenza diventa opzionale a monte. Finché non succede,
  etichette e scansione `/l/{code}` in Fabrino non sono promesse e
  il guard `scripts/check-module-wiring.php` della base la segnala
  come avviso dichiarato, non come errore nascosto.
- **Non verificato in questa passata**: branch di default del repo
  (il README dichiara branch di lavoro `dev`) e contenuto remoto
  oltre HEAD/manuali, per limite di richieste GitHub (429). Da
  riverificare prima di ogni push.

## Confini (cosa non sta qui)

- **Inventory non esiste come modulo separato**: deve diventare
  Warehouse. Giacenze, movimenti e conteggi stanno qui, non in un
  doppione con le stesse anagrafiche.
- **Catalog si divide**: gli articoli fisici (stock) stanno qui; i
  listini e i prezzi di vendita stanno in **Billing**. Qui non si
  vedono prezzi né margini.
- **Commesse in WorkOrder**: Warehouse dice cosa c'è e dove; lo
  scarico su una commessa lo registra WorkOrder.
- **Mezzi in Vehicle**: il furgone come mezzo (targa, documenti,
  scadenze) è Vehicle; il suo contenuto è una `Location` di
  Warehouse (deposito mobile). All'utente si mostra una schermata
  furgone aggregata, ma i dati restano nei due mattoncini.
- Clienti in **Customer**, personale in **Employee**.

## Chi interagisce davvero

| Tipo | Chi è | Perché |
|---|---|---|
| Utente normale | Magazziniere, capo squadra, operaio | Consulta giacenze e posizioni, registra movimenti e scarichi. **Non vede prezzi** |
| Admin | Responsabile magazzino della ditta | Crea magazzini, aree e posizioni; corregge con movimenti di rettifica |
| Superadmin | Gestore della piattaforma/base | Monta il modulo, risolve dipendenze e regole di posizionamento |

**Chi non interagisce**: il cliente finale non entra in Warehouse —
riceve comunicazioni da Notify e documenti da Billing, non giacenze.
Nel codice non risultano Policy dedicate (`app/Policies` assente
secondo la ricognizione del 23 dicembre): la separazione dei ruoli
dipende dal pannello e dai permessi della base (modulo User). Questi
manuali descrivono il confine previsto; va verificato nella base che
monta il modulo prima di prometterlo a un cliente.

- [user.md](user.md) · [admin.md](admin.md) · [superadmin.md](superadmin.md)

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.py` da eseguire prima di ogni push che tocca `docs/`.

## Prototipo manuals (28/12/2026)

File minimi obbligatori in `docs/manuals/`: `README.md` (indice),
`guest.md`, `user.md`, `admin.md`, `superadmin.md`,
`assets/README.md` (indice catture: reali esistenti citati + capture
list mancanti esatta). `commercialista.md` solo dove il ruolo è reale
(base e modulo Fabrino: `accountant_readonly`). Pagine argomento extra
solo se già reali in repo, linkate da questo indice, mai duplicati
`manuale-utente.md`/`user-manual.md`. Cap: `docs/` max 100 `.md`
ricorsivi e 10 sottocartelle ricorsive, guard
`scripts/check-docs-cap.sh`. Screenshot solo reali (app accesa, seed
sintetico dichiarato), nessun mockup presentato come reale.
