# Warehouse — manuale superadmin

## Scopo
Montare e configurare il modulo nella base: è il magazzino canonico
Laraxot, Inventory deve diventare Warehouse.

## Accesso
Codice e configurazione della base, non interfaccia utente finale.

## Operazioni (nomi reali)
- `module.json`: provider `WarehouseServiceProvider` e
  `Filament\AdminPanelProvider`, `requires: [Xot, Labeling]`,
  connessione DB `warehouse`.
- Estendere le regole di posizionamento (guard) dai moduli di dominio:
  il contenuto di un'unità è il morph `subject`, Warehouse non conosce
  il dominio (es. in Roosko `WasteLot`).
- Verificare che Labeling sia montato: senza, etichette e scansione
  `/l/{code}` non funzionano.

## Cosa non può fare
Inventare un secondo magazzino Inventory; bypassare l'immutabilità dei
movimenti da interfaccia.

## Errori frequenti
- **Errore noto**: `module.json` richiede `Labeling`, che non è tra i
  19 moduli di base_fabrino_fila5. Correzione proposta: decidere se
  Labeling entra nella base Fabrino o se la dipendenza diventa
  opzionale per etichette/scansione; finché non è deciso, il bootstrap
  Fabrino deve dichiararlo.
- Connessione DB `warehouse` non configurata nella base.

## Screenshot da catturare
Pannello moduli con Warehouse e Labeling attivi (superadmin).
