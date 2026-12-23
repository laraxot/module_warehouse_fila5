# Warehouse — manuale admin

## Scopo
Strutturare il magazzino della ditta: magazzini, aree con portata e
poligono sulla planimetria, posizioni etichettabili.

## Accesso
Pannello Filament, risorse `WarehouseResource`, `AreaResource`,
`LocationResource`.

## Operazioni (nomi reali)
- Creare `Warehouse` con `code` univoco, dimensioni mappa
  `map_width_m`/`map_height_m` e planimetria (PNG/JPEG/WebP, niente SVG).
- Creare `Area` con `type`, `max_weight_kg` (null = illimitata),
  `map_geometry` in metri, `color` `#rrggbb`; unique `(warehouse_id, code)`.
- Creare `Location` con codice `{area}-{codice}`, coordinate `x`/`y`,
  etichetta `LOC-{magazzino}-{codice}`.
- Supervisionare movimenti e rettifiche degli utenti.

## Cosa non può fare
Modificare o cancellare movimenti (registro immutabile); cambiare
dipendenze del modulo; gestire prezzi/listini (Billing).

## Errori frequenti
- Planimetria SVG rifiutata per sicurezza: usare PNG/JPEG/WebP.
- Codice area duplicato nello stesso magazzino.
- Colore area non `#rrggbb`: validato in form e modello.

## Screenshot da catturare
Form Warehouse con planimetria (admin), form Area con poligono (admin),
elenco Location con etichette (admin).
