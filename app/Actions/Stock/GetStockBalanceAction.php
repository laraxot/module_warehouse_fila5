<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Stock;

use Modules\Warehouse\Models\StockLedgerEntry;

/**
 * Giacenza di un articolo, totale o per posizione (deposito,
 * furgone, cantiere): somma del ledger append-only.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Inventory) con
 * permesso dell'autore, adattato ai confini Laraxot (Warehouse).
 */
final class GetStockBalanceAction
{
    public function execute(int $articleId, ?int $locationId = null): float
    {
        $balance = 0.0;
        StockLedgerEntry::query()
            ->where('article_id', $articleId)
            ->when($locationId !== null, static function ($query) use ($locationId): void {
                $query->where(static function ($inner) use ($locationId): void {
                    $inner->where('from_location_id', $locationId)
                        ->orWhere('to_location_id', $locationId);
                });
            })
            ->each(static function (StockLedgerEntry $entry) use (&$balance, $locationId): void {
                $balance += $entry->signedQuantity($locationId);
            });

        return $balance;
    }
}
