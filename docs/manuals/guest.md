# Manuale guest — Warehouse

## Chi sei come guest
Sei un visitatore non autenticato. Warehouse è il magazzino unico
Laraxot (articoli, giacenze, movimenti immutabili, posizioni,
furgone e cantiere come posizioni): si usa dal pannello Filament
della base, con ruoli e permessi di User/base.

## Cosa puoi fare davvero
- Solo arrivare alla pagina di accesso della base ospite e
  autenticarti se hai credenziali (funzione User/base).
- La scansione codici `/l/{code}` è del modulo Labeling, non di
  Warehouse: cosa veda un guest scansionando un'etichetta **non è
  dimostrato** in questo modulo e non va promesso.

## Cosa NON puoi fare
- Nessuna consultazione pubblica di giacenze, posizioni o movimenti.
- Nessuna policy dedicata nel modulo (`app/Policies` assente nelle
  letture verificate): magazziniere/operaio ([user.md](user.md)) e
  responsabile ([admin.md](admin.md)) sono separati da
  pannello/permessi della base, da verificare nella base ospite.
- I prezzi non stanno in Warehouse (Billing): un guest non vede
  né quantità né valori.

## Screenshot da catturare
1. URL pannello magazzino da guest: redirect/accesso negato reale.
2. Scansione `/l/{code}` da guest, solo per documentare l'esito
   reale di Labeling/base (nessun dato sensibile).
Nessuno screenshot guest verificato in repo in questo passaggio.

## Manuali collegati
- [Indice](README.md) · [Utente](user.md) · [Admin](admin.md) · [Superadmin](superadmin.md)
