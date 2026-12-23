<?php

declare(strict_types=1);

namespace Modules\Warehouse\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Tipi di movimento magazzino. Codici stabili in inglese; label, colore,
 * icona e descrizione nelle traduzioni
 * (`warehouse::stock_movement_kind_enum.values.<valore>.*`), mai hardcoded.
 * In iTER7 erano enum DB in italiano (carico/scarico/trasferimento/reso).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Modules/Inventory)
 * con permesso dell'autore, adattato ai confini Laraxot.
 */
enum StockMovementKindEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Load = 'load';
    case Issue = 'issue';
    case Transfer = 'transfer';
    case Return = 'return';
    case Adjustment = 'adjustment';

    /** Segno sulla giacenza della posizione di origine/destinazione. */
    public function signFor(bool $isDestination): int
    {
        return match ($this) {
            self::Load, self::Return => $isDestination ? 1 : 0,
            self::Issue => $isDestination ? 0 : -1,
            self::Transfer => $isDestination ? 1 : -1,
            self::Adjustment => $isDestination ? 1 : -1,
        };
    }
}
