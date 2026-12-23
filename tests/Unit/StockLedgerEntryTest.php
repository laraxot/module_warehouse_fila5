<?php

declare(strict_types=1);

use Modules\Warehouse\Enums\StockMovementKind;
use Modules\Warehouse\Models\StockLedgerEntry;

// Migrazione iTER7 -> Warehouse: segni del ledger, senza database.
test('carico e scarico muovono la giacenza con segno giusto', function (): void {
    $load = new StockLedgerEntry(['kind' => StockMovementKind::Load, 'quantity' => 10, 'to_location_id' => 1]);
    $issue = new StockLedgerEntry(['kind' => StockMovementKind::Issue, 'quantity' => 3, 'from_location_id' => 1, 'work_order_id' => 7]);
    $transfer = new StockLedgerEntry(['kind' => StockMovementKind::Transfer, 'quantity' => 2, 'from_location_id' => 1, 'to_location_id' => 2]);

    expect($load->signedQuantity())->toBe(10.0)
        ->and($issue->signedQuantity())->toBe(-3.0)
        ->and($transfer->signedQuantity())->toBe(0.0)
        ->and($transfer->signedQuantity(1))->toBe(-2.0)
        ->and($transfer->signedQuantity(2))->toBe(2.0)
        ->and($load->signedQuantity(2))->toBe(0.0);
});
