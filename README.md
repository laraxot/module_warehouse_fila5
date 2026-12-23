# Warehouse

**Il magazzino unico di Laraxot: articoli, giacenze, movimenti e
posizioni di deposito, furgone e cantiere.**

## Perché esiste

Ogni gestionale Laraxot che muove materiali ha bisogno di sapere tre
cose: cosa c'è, quanto ce n'è e dove si trova. Warehouse è il
mattoncino che risponde, una volta sola, per tutte le basi: il
magazzino è mappato in aree e posizioni, le unità di stock sono
tracciate e i movimenti sono immutabili, così la storia di un
articolo si ricostruisce sempre.

In Laraxot non esistono due moduli magazzino: `module_inventory_fila5`
deve diventare Warehouse. Le funzioni di inventario (giacenze,
movimenti, conteggi) stanno dentro questo modulo, non in un doppione
con le stesse anagrafiche.

## Cosa fa

Dai modelli e dalla struttura del modulo:

- `Warehouse`, `Area`, `Location`: magazzini, aree e posizioni
  mappate (deposito, furgone come deposito mobile, cantiere);
- `StockUnit`: unità di stock tracciate;
- `StockMovement`: movimenti di magazzino immutabili;
- regole di posizionamento (placement guard) componibili
  dall'applicazione ospite, in `app/Guards/` e `app/Contracts/`;
- azioni di dominio in `app/Actions/`, pannello Filament in
  `app/Filament/`, testi in `lang/`, test in `tests/`.

## Confini: cosa non fa

- Non gestisce preventivi, listini di vendita, costi e fatture: il
  ciclo commerciale sta in **Billing** (i prezzi di vendita non sono
  giacenze).
- Non gestisce commesse: lo scarico di materiale su una commessa è
  registrato da **WorkOrder**, che chiede a Warehouse cosa c'è e
  dove.
- Non gestisce clienti, personale o mezzi: **Customer**, **Employee**
  e **Vehicle** (il furgone come mezzo; il suo contenuto è una
  posizione di Warehouse).
- Non è un catalogo e-commerce: gli articoli qui sono stock fisico,
  non schede prodotto da vetrina.

## Installazione

Modulo Laraxot montato come submodule nella base ospite:

```ini
[submodule "laravel/Modules/Warehouse"]
	path = laravel/Modules/Warehouse
	url = git@github.com:laraxot/module_warehouse_fila5.git
```

`module.json` dichiara come requisiti i moduli **Xot** e **Labeling**
(da verificare al bootstrap della base ospite che Labeling sia
montato o che il requisito vada rimosso).

## Stack

PHP ^8.3, Laravel 13, Filament 5, modulo nwidart/laravel-modules.
Branch di lavoro: `dev`. Licenza MIT.

## Documentazione

- [docs/](docs/) — indice della documentazione del modulo e storie.
- Decisioni di confine Laraxot: `docs/wiki/module-boundaries.md`
  nella base ospite (es. base_fabrino_fila5).
