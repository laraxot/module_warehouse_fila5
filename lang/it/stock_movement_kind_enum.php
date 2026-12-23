<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * `warehouse::stock_movement_kind_enum.values.<valore>.<attributo>` (suffisso Enum nel nome file).
 */

return [
    'values' => [
        'load' => [
            'label' => 'Carico',
            'color' => 'success',
            'icon' => 'heroicon-o-arrow-down-tray',
            'description' => 'Materiale che entra in magazzino',
        ],
        'issue' => [
            'label' => 'Scarico su commessa',
            'color' => 'danger',
            'icon' => 'heroicon-o-arrow-up-tray',
            'description' => 'Materiale usato per una commessa',
        ],
        'transfer' => [
            'label' => 'Sposta',
            'color' => 'info',
            'icon' => 'heroicon-o-arrows-right-left',
            'description' => 'Materiale spostato tra deposito, furgone e cantiere',
        ],
        'return' => [
            'label' => 'Reso',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-left',
            'description' => 'Materiale rientrato in magazzino',
        ],
        'adjustment' => [
            'label' => 'Correzione',
            'color' => 'gray',
            'icon' => 'heroicon-o-scale',
            'description' => 'Correzione della giacenza con riga nuova',
        ],
    ],
];
