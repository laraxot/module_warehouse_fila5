# Warehouse — manuale utente normale

## Scopo

Trovare dove sta il materiale e registrare ogni spostamento: deposito,
furgone e cantiere sono posizioni dello stesso magazzino, non tre
magazzini separati.

## Accesso

Pannello Filament della base ospite, sezione magazzino. Il codice
scansionato di una posizione o di un'unità si risolve tramite Labeling
(`/l/{code}`) **solo se Labeling è montato nella base**: in Fabrino la
dipendenza è ancora da decidere, quindi la scansione non è promessa
finché non è verificata nella base.

## Operazioni (nomi reali)

- Consultare `StockUnit` (unità di stoccaggio, codice
  `SU-{anno}-{6 cifre}`) e la loro posizione attuale.
- Vedere la mappa del magazzino (`WarehouseMapPage`) e l'occupazione
  delle aree (`AreaOccupancyWidget`).
- Registrare movimenti (`StockMovement`): il registro è append-only
  (solo inserimento). Un errore si corregge con un nuovo movimento di
  rettifica, mai modificando o cancellando il vecchio: la storia di
  un articolo deve restare ricostruibile.
- Azioni sull'unità: sposta, annulla (void), rettifica peso — chiavi
  lang `move_stock_unit_header`, `void_stock_unit_header`,
  `adjust_stock_unit_weight_header`.
- Scaricare materiale su una commessa: l'uso si registra sulla
  commessa in WorkOrder; qui si registra il movimento di magazzino.

## Cosa non può fare

- Creare o eliminare magazzini, aree e posizioni (admin).
- Modificare o cancellare movimenti già registrati (nessuno può, da
  interfaccia: è il senso del registro immutabile).
- **Vedere prezzi, listini e margini**: stanno in Billing e non sono
  mostrati all'operaio. Vede quantità e posizioni, non valori.

## Errori frequenti

- Posizionamento rifiutato: guard di posizionamento attivo oppure
  portata dell'area (`max_weight_kg`) superata.
- Codice etichetta non risolto: Labeling non attivo nella base (in
  Fabrino: dipendenza ancora da decidere, vedi superadmin.md).
- Peso netto incoerente con la tara: rettificare con l'azione peso,
  non forzando il movimento.

## Screenshot

Nessuno presente in repo e nessuno verificato in questa passata.
Da catturare con dati demo (mai dati reali di clienti), ruolo utente:
elenco `StockUnit`, `WarehouseMapPage`, form di registrazione
movimento, `AreaOccupancyWidget`. Salvarli in `docs/manuals/assets/`
con nomi semantici e didascalia in questo file.
