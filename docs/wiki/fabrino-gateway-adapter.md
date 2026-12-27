# Adapter gateway — Warehouse

Operazioni esposte ai progetti ospiti: `warehouse.missing_materials`
(`WarehouseMissingMaterialsGatewayAction`) e `warehouse.stock_availability`
(`WarehouseStockAvailabilityGatewayAction`). Il primo progetto ospite e' Fabrino:
contratto payload/risposta nella sua base, `docs/wiki/gateway-dominio.md`
(env `FABRINO_GATEWAY_*_ACTION`, spente di default). Classi e firme
`execute(array $payload): array` sono il contratto: non si rinominano.

Il modulo resta agnostico (decisione di Marco del 27/12/2026, issue #8):

- lettura schema fail-closed dal trait di Xot `ReadsGatewaySchema`: colonne
  lette solo se esistono (sulla connection `warehouse`), tenant obbligatorio,
  campo obbligatorio assente = risposta vuota (il front mostra "da collegare");
- ruoli riconosciuti e chiavi vietate del payload sono **configurazione del
  progetto** (`GatewayPolicyData`, chiave `gateway` del suo
  `config/local/<tenant>/xra.php`). Senza, nessun ruolo e' riconosciuto e gli
  adapter rispondono vuoto. I valori di Fabrino (ruoli owner/team_lead/worker
  con alias, chiavi economiche vietate) sono in
  `Modules/Xot/docs/wiki/gateway-adapters.md`, da incollare nel tenant di
  Fabrino;
- le risposte non hanno prezzi per costruzione.

Prova: `tests/Feature/Gateways/GatewayRolesFromProjectConfigTest.php`
(con i valori di Fabrino risposta come prima, senza configurazione vuota).

Accensione: migration additiva del pacchetto se presente, Pest del
modulo, prova due ditte/due operai sui submodule montati, poi una
env alla volta. Ridurre i candidati colonna alla colonna vera e
aggiornare questa pagina con la prova.

## Census colonne reali (dev c702be94, 2026-12-26)

Modelli: Area, Article, Location, MaterialKit(+Item),
StockLedgerEntry, StockMovement, StockUnit, Warehouse.
`StockUnit` e' un contenitore: warehouse_id, code, container_type,
status, location_id, net/tare_weight_kg, subject_type/id,
received_at — nessuna colonna quantita' ne' soglia minima.
`Location` (warehouse_locations): area_id, code, name, x, y,
max_weight_kg, is_active. Quindi `missing_materials` resta
fail-closed finche' non esiste una superficie quantita'/soglia
(Article/StockLedgerEntry da decidere): non accendere l'env prima.
