# Warehouse — manuale utente normale

## Scopo
Trovare dove sta il materiale e registrare ogni spostamento: deposito,
furgone e cantiere sono posizioni dello stesso magazzino.

## Accesso
Pannello Filament della base, sezione magazzino. Il codice scansionato
di una posizione o unità si risolve tramite Labeling (`/l/{code}`).

## Operazioni (nomi reali)
- Consultare `StockUnit` (unità di stoccaggio, codice `SU-{anno}-{6 cifre}`)
  e la loro posizione.
- Vedere la mappa del magazzino (`WarehouseMapPage`) e l'occupazione
  delle aree (`AreaOccupancyWidget`).
- Registrare movimenti (`StockMovement`): il registro è solo-insert,
  un errore si corregge con un nuovo movimento, non modificando il vecchio.
- Azioni su unità: sposta, annulla (void), rettifica peso — nomi lang
  `move_stock_unit_header`, `void_stock_unit_header`,
  `adjust_stock_unit_weight_header`.

## Cosa non può fare
Creare o eliminare magazzini, aree e posizioni; modificare movimenti
già registrati; vedere prezzi e margini (stanno in Billing).

## Errori frequenti
- Posizionamento rifiutato: guard di posizionamento o portata area
  (`max_weight_kg`) superata.
- Codice etichetta non risolto: Labeling non attivo nella base.
- Peso netto incoerente con tara: rettificare con l'azione peso.

## Screenshot da catturare
Nessuno presente in repo. Da catturare con dati demo: elenco StockUnit
(utente), WarehouseMapPage (utente), form movimento (utente),
AreaOccupancyWidget (utente).
