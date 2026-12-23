# Migrazione iTER7 -> Warehouse

Fonte: `dade1987/gestionale_commesse` (iTER7), permesso dell'autore
riferito da Marco il 2026-12-23. Adattato ai confini Laraxot.

## Fusioni

- `Modules/Inventory` -> **Warehouse** (canonico il luogo, mai
  Inventory top-level): movimenti come ledger append-only
  (`StockLedgerEntry`, solo inserimento, correzioni con riga nuova),
  giacenze per posizione deposito/furgone/cantiere
  (`GetStockBalanceAction`), scarico su commessa con `work_order_id`.
- `Modules/Catalog` diviso: articoli qui (`Article`, solo costo
  d'acquisto), listini e prezzi di vendita in **Billing**. Metel e
  tassonomie Catalog restano fuori (verticale elettrico iTER7).
- `Modules/Bom` solo come kit materiali semplice (`MaterialKit` +
  righe, P2): niente distinte industriali ne' Production.
- Posizione-furgone: `vehicle_id` sulla posizione magazzino e sulle
  righe ledger; il mezzo resta nel modulo **Vehicle**, qui il suo
  contenuto. In iTER7 `warehouses.vehicle_id` faceva lo stesso.
- Tipi movimento: `StockMovementKindEnum` (prototipo Laraxot:
  `HasColor/HasIcon/HasLabel` + `Modules\Xot\Traits\EnumTrait`),
  codici inglesi stabili (`load/issue/transfer/return/adjustment`),
  label/colore/icona/descrizione in
  `lang/{it,en}/stock_movement_kind_enum.php`
  (`warehouse::stock_movement_kind_enum.values.<valore>.*`), mai
  hardcoded; in sorgente erano enum DB in italiano.

## Dipendenza Labeling: dichiarata, non inventata

`module.json` di Warehouse richiede **Xot e Labeling**; Labeling
**non e' tra i 19 moduli Fabrino**. Il codice migrato qui non usa
Labeling. Finche' Marco non decide (montare Labeling nella base o
rimuovere il requisito), etichette e scansione `/l/{code}` non sono
disponibili in Fabrino e il bootstrap puo' segnalare il requisito
mancante. Nessun sostituto inventato in questa passata.

## Residui

- Raccordo ledger quantita' con `StockMovement`/`StockUnit`
  esistenti (unita' tracciate): da verificare su app viva al
  bootstrap, unificare se duplicano.
- Schermate Filament articoli/kit/giacenze e scarico in due tocchi.
- Verifica migrazione + Pest nel modulo al bootstrap: qui `php -l`.
