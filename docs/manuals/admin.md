# Warehouse — manuale admin

## Scopo

Strutturare il magazzino della ditta: magazzini, aree con portata e
poligono sulla planimetria, posizioni etichettabili — inclusi furgone
(deposito mobile) e cantiere come posizioni.

## Accesso

Pannello Filament della base, risorse `WarehouseResource`,
`AreaResource`, `LocationResource`. Il ruolo admin è assegnato dalla
base (modulo User): Warehouse non ha Policy proprie verificate, quindi
chi è admin va controllato nella base ospite.

## Operazioni (nomi reali)

- Creare `Warehouse` con `code` univoco, dimensioni mappa
  `map_width_m`/`map_height_m` e planimetria in PNG/JPEG/WebP
  (niente SVG, rifiutato per sicurezza).
- Creare `Area` con `type`, `max_weight_kg` (null = portata
  illimitata), `map_geometry` in metri, `color` in formato `#rrggbb`;
  unicità `(warehouse_id, code)`.
- Creare `Location` con codice `{area}-{codice}`, coordinate `x`/`y`
  sulla mappa, etichetta `LOC-{magazzino}-{codice}`.
- Supervisionare movimenti e rettifiche degli utenti: le correzioni
  avvengono sempre con nuovi movimenti, anche per l'admin.

## Cosa non può fare

- Modificare o cancellare movimenti (registro immutabile per tutti).
- Cambiare dipendenze o configurazione del modulo (superadmin).
- Gestire prezzi e listini: Billing. L'admin di magazzino non è
  automaticamente chi vede i margini: sono permessi distinti nella
  base.

## Errori frequenti

- Planimetria SVG rifiutata: usare PNG/JPEG/WebP.
- Codice area duplicato nello stesso magazzino: l'unicità è per
  magazzino, lo stesso codice in due magazzini è ammesso.
- Colore area non `#rrggbb`: validato in form e in modello.
- Etichette non stampabili/scansionabili: dipende da Labeling, in
  Fabrino ancora da decidere (vedi superadmin.md).

## Screenshot

Nessuno presente in repo e nessuno verificato in questa passata.
Da catturare con dati demo, ruolo admin: form `Warehouse` con
planimetria, form `Area` con poligono, elenco `Location` con
etichette. Salvarli in `docs/manuals/assets/` con nomi semantici.
