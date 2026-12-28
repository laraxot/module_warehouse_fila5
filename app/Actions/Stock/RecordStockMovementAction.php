<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Stock;

use Carbon\CarbonImmutable;
use InvalidArgumentException;
use Modules\Warehouse\Enums\StockMovementKindEnum;
use Modules\Warehouse\Models\StockLedgerEntry;

/**
 * Registra un movimento nel ledger append-only (carico, scarico,
 * trasferimento deposito/furgone/cantiere, reso, correzione).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7,
 * Inventory/CreateInventoryMovementAction) con permesso dell'autore,
 * adattato ai confini Laraxot (Inventory -> Warehouse, Product ->
 * Article). Niente prezzi di vendita qui: stanno in Billing.
 */
final class RecordStockMovementAction
{
    public function execute(
        int $articleId,
        StockMovementKindEnum $kind,
        float $quantity,
        ?int $fromLocationId = null,
        ?int $toLocationId = null,
        ?int $vehicleId = null,
        ?int $workOrderId = null,
        ?string $createdByUserId = null,
        ?string $note = null,
    ): StockLedgerEntry {
        if ($kind !== StockMovementKindEnum::Adjustment && $quantity <= 0) {
            throw new InvalidArgumentException('La quantita deve essere maggiore di zero.');
        }
        if ($kind === StockMovementKindEnum::Transfer && ($fromLocationId === null || $toLocationId === null)) {
            throw new InvalidArgumentException('Un trasferimento vuole posizione di partenza e di arrivo.');
        }
        if ($kind === StockMovementKindEnum::Issue && $fromLocationId === null && $vehicleId === null) {
            throw new InvalidArgumentException('Lo scarico vuole la posizione o il furgone da cui esce il materiale.');
        }

        /** @var StockLedgerEntry $entry */
        $entry = StockLedgerEntry::query()->create([
            'article_id' => $articleId,
            'kind' => $kind,
            'quantity' => $quantity,
            'from_location_id' => $fromLocationId,
            'to_location_id' => $toLocationId,
            'vehicle_id' => $vehicleId,
            'work_order_id' => $workOrderId,
            'created_by_user_id' => $createdByUserId,
            'occurred_at' => CarbonImmutable::now(),
            'note' => $note,
        ]);

        return $entry;
    }

    /** Scarico materiale su commessa in un gesto. */
    public function issueToWorkOrder(
        int $articleId,
        float $quantity,
        int $workOrderId,
        ?int $fromLocationId = null,
        ?int $vehicleId = null,
        ?string $createdByUserId = null,
    ): StockLedgerEntry {
        return $this->execute(
            articleId: $articleId,
            kind: StockMovementKindEnum::Issue,
            quantity: $quantity,
            fromLocationId: $fromLocationId,
            vehicleId: $vehicleId,
            workOrderId: $workOrderId,
            createdByUserId: $createdByUserId,
        );
    }
}
