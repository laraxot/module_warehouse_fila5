# Adapter gateway Fabrino — Warehouse

Operazioni proprietarie: missing_materials. Contratto payload/risposta nella
base Fabrino, `docs/wiki/gateway-dominio.md` (14 operazioni, env
`FABRINO_GATEWAY_*_ACTION`, spente di default).

Modelli reali: StockUnit da README staging verificato nel codice; ricensire GitHub a quota libera; senza soglia minima dichiarata resta scollegato. Le colonne non sono inventate: l'adapter
legge solo colonne esistenti (candidati in `MapsGatewaySchema`),
tenant assente o campo obbligatorio assente = vuoto/false
(fail-closed, il front mostra "da collegare"). Extra e scheda
operaio senza prezzi; payload con campi economici negato.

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
