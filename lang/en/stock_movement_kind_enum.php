<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * `warehouse::stock_movement_kind_enum.values.<valore>.<attributo>` (suffisso Enum nel nome file).
 */

return [
    'values' => [
        'load' => [
            'label' => 'Stock in',
            'color' => 'success',
            'icon' => 'heroicon-o-arrow-down-tray',
            'description' => 'Material coming into stock',
        ],
        'issue' => [
            'label' => 'Issue to job',
            'color' => 'danger',
            'icon' => 'heroicon-o-arrow-up-tray',
            'description' => 'Material used for a job',
        ],
        'transfer' => [
            'label' => 'Move',
            'color' => 'info',
            'icon' => 'heroicon-o-arrows-right-left',
            'description' => 'Material moved between depot, van and site',
        ],
        'return' => [
            'label' => 'Return',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-left',
            'description' => 'Material returned to stock',
        ],
        'adjustment' => [
            'label' => 'Adjustment',
            'color' => 'gray',
            'icon' => 'heroicon-o-scale',
            'description' => 'Stock correction with a new ledger row',
        ],
    ],
];
