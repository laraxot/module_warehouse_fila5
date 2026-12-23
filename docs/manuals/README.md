# Manuali Warehouse

Magazzino unico Laraxot: magazzini, aree, posizioni, unità di
stoccaggio e movimenti immutabili. Interfaccia Filament
(`WarehouseResource`, `AreaResource`, `LocationResource`,
`StockUnitResource`, `StockMovementResource`, `WarehouseMapPage`,
`AreaOccupancyWidget`); nessuna route propria, la scansione codici è
del modulo Labeling (`/l/{code}`).

## Tipi di utente che interagiscono davvero

| Tipo | Chi è | Perché |
|---|---|---|
| Utente normale | Magazziniere, capo squadra, operaio | Consulta giacenze e posizioni, registra movimenti e scarichi |
| Admin | Responsabile magazzino della ditta | Crea magazzini, aree e posizioni, corregge con movimenti di rettifica |
| Superadmin | Gestore della piattaforma/base | Configura modulo, dipendenze e regole di posizionamento |

Nel codice non ci sono Policy dedicate (`app/Policies` assente): la
separazione dei ruoli dipende dal pannello e dai permessi della base
(User). I manuali descrivono il confine previsto, da verificare nella
base che monta il modulo.

- [user.md](user.md) · [admin.md](admin.md) · [superadmin.md](superadmin.md)
