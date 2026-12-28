<?php

declare(strict_types=1);

namespace Modules\Warehouse\Models;

use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Warehouse\Enums\StockMovementKindEnum;

/**
 * Riga del registro movimenti: solo inserimento (append-only), mai
 * modifica o cancellazione. La giacenza e' la somma delle righe per
 * articolo e posizione (deposito, furgone, cantiere). Lo scarico su
 * commessa porta work_order_id.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7,
 * Inventory/InventoryMovement) con permesso dell'autore, adattato ai
 * confini Laraxot (Inventory -> Warehouse). Le posizioni esistenti
 * (Area/Location/StockUnit) restano; qui le posizioni sono id, la
 * posizione-furgone referenzia il veicolo (modulo Vehicle).
 *
 * @property int $id
 * @property int $article_id
 * @property StockMovementKindEnum $kind
 * @property string $quantity
 * @property int|null $from_location_id
 * @property int|null $to_location_id
 * @property int|null $vehicle_id
 * @property int|null $work_order_id
 * @property string|null $created_by_user_id
 * @property CarbonInterface $occurred_at
 * @property string|null $note
 */
final class StockLedgerEntry extends Model
{
    protected $table = 'stock_ledger_entries';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['kind' => StockMovementKindEnum::class, 'occurred_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        self::updating(static function (): void {
            throw new DomainException('Il registro magazzino non si modifica: si aggiunge una riga di correzione.');
        });
        self::deleting(static function (): void {
            throw new DomainException('Il registro magazzino non si cancella: si aggiunge una riga di correzione.');
        });
    }

    /** @return BelongsTo<Article, $this> */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /** Quantita' con segno per una posizione (null = totale articolo). */
    public function signedQuantity(?int $locationId = null): float
    {
        $quantity = (float) $this->quantity;
        if ($this->kind === StockMovementKindEnum::Adjustment) {
            // Correzione: la quantita' porta gia' il segno.
            return $locationId === null || $this->to_location_id === $locationId ? $quantity : 0.0;
        }
        if ($locationId === null) {
            // Totale articolo: carico/reso +, scarico -, trasferimento 0.
            return $quantity * ($this->kind->signFor(true) + $this->kind->signFor(false));
        }
        if ($this->to_location_id === $locationId) {
            return $quantity * $this->kind->signFor(true);
        }
        if ($this->from_location_id === $locationId) {
            return $quantity * $this->kind->signFor(false);
        }

        return 0.0;
    }
}
