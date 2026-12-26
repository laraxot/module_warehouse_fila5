# Warehouse — manuale superadmin

## Scopo

Montare e configurare il modulo nella base ospite. Warehouse è il
magazzino canonico Laraxot: **Inventory deve diventare Warehouse**,
mai un secondo modulo con le stesse anagrafiche. Gli articoli fisici
di Catalog stanno qui; listini e prezzi in Billing.

## Accesso

Codice e configurazione della base, non interfaccia utente finale.

## Operazioni (nomi reali)

- `module.json`: provider `WarehouseServiceProvider` e
  `Filament\AdminPanelProvider`, `requires: [Xot, Labeling]`,
  connessione DB `warehouse` da configurare nella base.
- Estendere le regole di posizionamento (guard in `app/Guards/`,
  contratti in `app/Contracts/`) dai moduli di dominio: il contenuto
  di un'unità è il morph `subject`, Warehouse non conosce il dominio
  (es. in altre basi il lotto rifiuti).
- Enum di dominio in prototipo Laraxot: `StockMovementKindEnum`
  implementa `HasColor`, `HasIcon`, `HasLabel` con `EnumTrait`;
  label/colore/icona nelle traduzioni, mai `match` hardcoded.
- Verificare che Labeling sia montato se servono etichette e
  scansione `/l/{code}`: in Fabrino non è montato (dichiarato).

## Stato e decisioni aperte

- **Dipendenza esterna dichiarata**: `module.json` richiede
  `Labeling`, che non è tra i 19 moduli montati in
  base_fabrino_fila5. Labeling entra solo con ADR, oppure la
  dipendenza diventa opzionale a monte (etichette/scansione come
  funzione aggiuntiva). Finché non succede, il guard wiring della
  base la segnala e i manuali non promettono la scansione.
- Branch di lavoro dichiarato `dev`; branch di default del repo non
  riverificato in questa passata (limite GitHub 429): verificare
  prima del push di questi manuali.

## Cosa non può fare

- Inventare un secondo magazzino Inventory o montare un doppione.
- Bypassare l'immutabilità dei movimenti da interfaccia: eventuali
  correzioni straordinarie sono operazioni di piattaforma tracciate,
  non una funzione utente.

## Errori frequenti

- Connessione DB `warehouse` non configurata nella base.
- Labeling assente: etichette e `/l/{code}` non funzionano.
- Guard di dominio che importa classi Warehouse al contrario:
  il dominio estende il guard, Warehouse resta agnostico.

## Screenshot

Da catturare, ruolo superadmin: pannello moduli della base con
Warehouse (e Labeling, se montato) attivi. Nessuno verificato in
questa passata; salvarli in `docs/manuals/assets/`.
